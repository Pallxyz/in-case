<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Jadwal mingguan: kegiatan yang diberi hari (mis. "Olahraga Senin") otomatis menjadi
 * kegiatan aktif pada hari itu, dengan tanggal perjalanan = hari ini.
 *
 * Penyesuaian dijalankan malas (saat pengguna membuka aplikasi atau scan pertama hari itu),
 * jadi tidak butuh proses terjadwal. Cukup SEKALI per hari per pengguna, supaya pilihan manual
 * pengguna setelah itu tidak ditimpa lagi.
 */
class WeeklyScheduleService
{
    public function __construct(private ScanModeService $modes) {}

    public function syncFor(User $user): void
    {
        $key = $this->key($user);

        if (cache()->has($key)) {
            return;
        }

        cache()->put($key, true, now()->endOfDay());

        $activity = $this->scheduledFor($user, today());

        if (! $activity) {
            return;
        }

        if ($activity->is_active && $activity->trip_date->isSameDay(today())) {
            return;
        }

        $activity->activate();
        $activity->restart(today());
        $this->modes->clear($user);
    }

    /** Dipanggil setelah kegiatan dibuat atau diubah, supaya jadwal baru langsung dihitung. */
    public function forget(User $user): void
    {
        cache()->forget($this->key($user));
    }

    /** Kegiatan terjadwal untuk tanggal tertentu (kalau ada beberapa, yang paling lama dibuat). */
    public function scheduledFor(User $user, CarbonInterface $date): ?Activity
    {
        return Activity::where('user_id', $user->id)
            ->whereNotNull('weekdays')
            ->orderBy('id')
            ->get()
            ->first(fn (Activity $a) => $a->runsOn($date));
    }

    private function key(User $user): string
    {
        return "weekly-schedule-synced:{$user->id}:" . today()->toDateString();
    }
}