<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Item;
use App\Models\User;
use App\Notifications\DailyPackingReminderNotification;
use App\Services\ScanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Jadwal mingguan: kegiatan dengan hari berulang (mis. "Sekolah Senin") otomatis aktif pada harinya.
 */
class WeeklyScheduleTest extends TestCase
{
    use RefreshDatabase;

    // 2026-11-16 = Senin, 2026-11-17 = Selasa, 2026-11-21 = Sabtu
    private const MONDAY = '2026-11-16 07:00:00';
    private const TUESDAY = '2026-11-17 07:00:00';
    private const SATURDAY = '2026-11-21 07:00:00';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function school(User $user, string $name, array $days, int $itemCount = 2): array
    {
        $items = collect(range(1, $itemCount))->map(fn ($n) => Item::create([
            'user_id' => $user->id, 'name' => "{$name} {$n}", 'rfid_uid' => "{$name}-{$user->id}-{$n}", 'quantity' => 1, 'status' => 'active',
        ]));

        $activity = Activity::create([
            'user_id' => $user->id, 'name' => $name, 'trip_date' => '2026-01-01', 'weekdays' => $days,
        ]);
        $activity->items()->sync($items->pluck('id'));

        return [$activity, $items];
    }

    public function test_kegiatan_berjadwal_otomatis_aktif_sesuai_hari(): void
    {
        $user = User::factory()->create();
        [$senin] = $this->school($user, 'Senin', [1]);
        [$selasa] = $this->school($user, 'Selasa', [2]);

        $this->actingAs($user);

        Carbon::setTestNow(self::MONDAY);
        $this->get(route('dashboard'))->assertRedirect(route('activities.show', $senin));
        $this->assertTrue($senin->fresh()->is_active);
        $this->assertSame('2026-11-16', $senin->fresh()->trip_date->toDateString());

        Carbon::setTestNow(self::TUESDAY);
        $this->get(route('dashboard'))->assertRedirect(route('activities.show', $selasa));
        $this->assertFalse($senin->fresh()->is_active);
        $this->assertTrue($selasa->fresh()->is_active);
        $this->assertSame('2026-11-17', $selasa->fresh()->trip_date->toDateString());
    }

    public function test_pilihan_manual_tidak_ditimpa_di_hari_yang_sama(): void
    {
        $user = User::factory()->create();
        [$senin] = $this->school($user, 'Senin', [1]);
        $lain = Activity::create(['user_id' => $user->id, 'name' => 'Les', 'trip_date' => '2026-11-16']);

        $this->actingAs($user);
        Carbon::setTestNow(self::MONDAY);

        $this->get(route('dashboard'));
        $this->assertTrue($senin->fresh()->is_active);

        $this->post(route('activities.activate', $lain));
        $this->get(route('dashboard'))->assertRedirect(route('activities.show', $lain));
        $this->assertTrue($lain->fresh()->is_active);
        $this->assertFalse($senin->fresh()->is_active);
    }

    public function test_hari_tanpa_jadwal_tidak_mengubah_kegiatan_aktif(): void
    {
        $user = User::factory()->create();
        [$senin] = $this->school($user, 'Senin', [1]);
        $senin->activate();
        $senin->update(['trip_date' => '2026-11-30']); // belum lewat, jadi masih aktif

        $this->actingAs($user);
        Carbon::setTestNow(self::SATURDAY);

        $this->get(route('dashboard'))->assertRedirect(route('activities.show', $senin));
        $this->assertSame('2026-11-30', $senin->fresh()->trip_date->toDateString());
    }

    public function test_scan_pertama_di_hari_itu_langsung_dicatat_ke_kegiatan_hari_itu(): void
    {
        $user = User::factory()->create();
        [$senin, $items] = $this->school($user, 'Senin', [1], 2);

        Carbon::setTestNow(self::MONDAY);

        $result = app(ScanService::class)->handle($items[0]->rfid_uid);

        $this->assertSame(200, $result['code']);
        $this->assertNotSame('no_activity', $result['body']['status']);
        $this->assertTrue($senin->fresh()->is_active);
        // whereDate: kolom date bisa tersimpan sebagai "2026-11-16 00:00:00" di SQLite.
        $this->assertSame(1, \App\Models\ScanLog::where('activity_id', $senin->id)->where('phase', 'packing')->whereDate('for_date', '2026-11-16')->count());
    }

    public function test_form_menyimpan_hari_berulang_dan_menolak_hari_tidak_valid(): void
    {
        $user = User::factory()->create();
        $item = Item::create(['user_id' => $user->id, 'name' => 'Buku', 'rfid_uid' => 'B-1', 'quantity' => 1, 'status' => 'active']);
        $this->actingAs($user);

        $this->post(route('activities.store'), [
            'name' => 'Sekolah Senin dan Rabu', 'weekdays' => ['3', '1', '1'], 'item_ids' => [$item->id],
        ])->assertSessionHasNoErrors();

        $activity = Activity::first();
        $this->assertSame([1, 3], $activity->weekdays);
        $this->assertSame('Setiap Senin, Rabu', $activity->weekdayLabel());

        $this->put(route('activities.update', $activity), ['name' => 'Sekolah', 'weekdays' => ['9']])
            ->assertSessionHasErrors('weekdays.0');

        $this->put(route('activities.update', $activity), ['name' => 'Sekolah'])->assertSessionHasNoErrors();
        $this->assertNull($activity->fresh()->weekdays);
    }

    public function test_pengingat_untuk_kegiatan_berjadwal_besok(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->school($user, 'Selasa', [2]);

        Carbon::setTestNow(self::MONDAY);
        $this->artisan('incase:send-item-reminders')->assertSuccessful();

        Notification::assertSentToTimes($user, DailyPackingReminderNotification::class, 1);
    }

    public function test_tidak_ada_pengingat_kalau_hari_kegiatan_masih_jauh(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->school($user, 'Jumat', [5]);

        Carbon::setTestNow(self::MONDAY);
        $this->artisan('incase:send-item-reminders')->assertSuccessful();

        Notification::assertNothingSent();
    }
}