<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Notifications\DailyPackingReminderNotification;
use App\Services\PackingChecklistService;
use Carbon\CarbonInterface;
use Illuminate\Console\Command;

class SendItemReminders extends Command
{
    protected $signature = 'incase:send-item-reminders';

    protected $description = 'Kirim pengingat "siapkan barangmu" untuk kegiatan yang berlangsung hari ini atau besok (termasuk kegiatan berjadwal mingguan)';

    public function __construct(private PackingChecklistService $checklist)
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $sent = [];

        // 1. Kegiatan aktif dengan tanggal perjalanan hari ini atau besok.
        Activity::with('user')
            ->where('is_active', true)
            ->whereDate('trip_date', '>=', today())
            ->whereDate('trip_date', '<=', today()->addDay())
            ->chunkById(100, function ($activities) use (&$sent) {
                foreach ($activities as $activity) {
                    $this->remind($activity, $activity->trip_date, $sent);
                }
            });

        // 2. Kegiatan berjadwal mingguan yang jatuh hari ini atau besok.
        Activity::with('user')
            ->whereNotNull('weekdays')
            ->chunkById(100, function ($activities) use (&$sent) {
                foreach ($activities as $activity) {
                    foreach ([today(), today()->addDay()] as $day) {
                        if ($activity->runsOn($day)) {
                            $this->remind($activity, $day, $sent);
                        }
                    }
                }
            });
    }

    /** Satu pengingat per kegiatan per tanggal, dihitung untuk tanggal itu. */
    private function remind(Activity $activity, CarbonInterface $date, array &$sent): void
    {
        $key = $activity->id . '|' . $date->toDateString();

        if (isset($sent[$key])) {
            return;
        }

        $sent[$key] = true;

        // Hitung barang yang belum dipindai untuk tanggal tersebut (bukan trip_date tersimpan).
        $forDate = $activity->replicate();
        $forDate->id = $activity->id;
        $forDate->trip_date = $date->copy()->startOfDay();

        $missing = $this->checklist->missingItems($forDate);

        if ($missing->isEmpty()) {
            return;
        }

        $activity->user->notify(
            new DailyPackingReminderNotification($date->copy()->startOfDay(), $missing->pluck('name'))
        );
    }
}