<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Barang baru ditambahkan lewat form kegiatan (bukan lewat halaman Barang).
 */
class ActivityNewItemsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function payload(array $extra = []): array
    {
        return $extra + ['name' => 'Camping', 'trip_date' => today()->toDateString()];
    }

    public function test_kegiatan_bisa_dibuat_dengan_barang_lama_dan_barang_baru(): void
    {
        $user = User::factory()->create();
        $lama = Item::create(['user_id' => $user->id, 'name' => 'Jaket', 'quantity' => 1, 'status' => 'active']);

        $this->actingAs($user)->post('/activities', $this->payload([
            'item_ids' => [$lama->id],
            'new_items' => [
                ['name' => 'Tenda', 'rfid_uid' => 'UID-TENDA', 'is_valuable' => '1'],
                ['name' => 'Senter', 'rfid_uid' => ''],
            ],
        ]))->assertSessionHasNoErrors();

        $activity = Activity::where('user_id', $user->id)->firstOrFail();
        $this->assertEqualsCanonicalizing(['Jaket', 'Tenda', 'Senter'], $activity->items->pluck('name')->all());

        $tenda = Item::where('name', 'Tenda')->firstOrFail();
        $this->assertSame($user->id, $tenda->user_id);
        $this->assertSame('UID-TENDA', $tenda->rfid_uid);
        $this->assertTrue((bool) $tenda->is_valuable);
        $this->assertNull(Item::where('name', 'Senter')->value('rfid_uid'));
    }

    public function test_baris_barang_baru_yang_kosong_diabaikan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/activities', $this->payload([
            'new_items' => [['name' => '', 'rfid_uid' => ''], ['name' => 'Matras', 'rfid_uid' => '']],
        ]))->assertSessionHasNoErrors();

        $this->assertSame(1, Item::where('user_id', $user->id)->count());
    }

    public function test_nama_sama_memakai_barang_lama_dan_tidak_dobel(): void
    {
        $user = User::factory()->create();
        $lama = Item::create(['user_id' => $user->id, 'name' => 'Power Bank', 'quantity' => 1, 'status' => 'active']);

        $this->actingAs($user)->post('/activities', $this->payload([
            'new_items' => [['name' => 'power bank', 'rfid_uid' => 'UID-PB']],
        ]))->assertSessionHasNoErrors();

        $this->assertSame(1, Item::where('user_id', $user->id)->count());
        $this->assertSame('UID-PB', $lama->fresh()->rfid_uid);
        $this->assertTrue(Activity::first()->items->contains($lama));
    }

    public function test_stiker_yang_sudah_dipakai_ditolak(): void
    {
        $user = User::factory()->create();
        Item::create(['user_id' => $user->id, 'name' => 'Jaket', 'rfid_uid' => 'UID-1', 'quantity' => 1, 'status' => 'active']);

        $this->actingAs($user)->post('/activities', $this->payload([
            'new_items' => [['name' => 'Tenda', 'rfid_uid' => 'UID-1']],
        ]))->assertSessionHasErrors('new_items.0.rfid_uid');

        $this->assertSame(0, Activity::count());
        $this->assertNull(Item::where('name', 'Tenda')->first());
    }

    public function test_dua_barang_baru_tidak_boleh_memakai_stiker_yang_sama(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/activities', $this->payload([
            'new_items' => [
                ['name' => 'Tenda', 'rfid_uid' => 'UID-X'],
                ['name' => 'Matras', 'rfid_uid' => 'UID-X'],
            ],
        ]))->assertSessionHasErrors('new_items.1.rfid_uid');

        $this->assertSame(0, Item::count());
    }

    public function test_barang_baru_wajib_bernama_kalau_stiker_diisi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/activities', $this->payload([
            'new_items' => [['name' => '', 'rfid_uid' => 'UID-Z']],
        ]))->assertSessionHasErrors('new_items.0.name');
    }

    public function test_ubah_kegiatan_juga_bisa_menambah_barang_baru(): void
    {
        $user = User::factory()->create();
        $activity = Activity::create(['user_id' => $user->id, 'name' => 'Hiking', 'trip_date' => today()]);

        $this->actingAs($user)->put("/activities/{$activity->id}", $this->payload([
            'name' => 'Hiking',
            'new_items' => [['name' => 'Sleeping bag', 'rfid_uid' => 'UID-SB']],
        ]))->assertSessionHasNoErrors();

        $this->assertSame(['Sleeping bag'], $activity->fresh()->items->pluck('name')->all());
    }

    public function test_form_kegiatan_tampil_walau_belum_punya_barang(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/activities')
            ->assertOk()
            ->assertSee('Tambah barang baru')
            ->assertDontSee('Tambah barang dulu');
    }

    public function test_halaman_barang_tidak_lagi_punya_tombol_tambah(): void
    {
        $user = User::factory()->create();
        Item::create(['user_id' => $user->id, 'name' => 'Jaket', 'quantity' => 1, 'status' => 'active']);

        $this->actingAs($user)->get('/items')
            ->assertOk()
            ->assertSee('Jaket')
            ->assertDontSee('Tambah Barang')
            ->assertSee('Buka Kegiatan');
    }

    public function test_halaman_pindai_menjelaskan_alur_dan_posisi_kegiatan(): void
    {
        $user = User::factory()->create();
        $jaket = Item::create(['user_id' => $user->id, 'name' => 'Jaket', 'quantity' => 1, 'status' => 'active']);
        $activity = Activity::create(['user_id' => $user->id, 'name' => 'Hiking', 'trip_date' => today()]);
        $activity->items()->sync([$jaket->id]);
        $activity->activate();

        $this->actingAs($user)->get('/scan-history')
            ->assertOk()
            ->assertSee('Bagaimana alur pindainya?')
            ->assertSee('Sebelum berangkat')
            ->assertSee('0 dari 1 barang terpindai')
            ->assertSee('Belum dimulai');
    }

    public function test_landing_punya_menu_hamburger(): void
    {
        $this->get('/')->assertOk()->assertSee('Buka menu')->assertSee('menu-seluler', false);
    }
}