<?php

namespace App\Http\Controllers;

use App\Services\WeeklyScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dasbor = halaman kegiatan yang sedang aktif.
     * Kegiatan berjadwal untuk hari ini otomatis diaktifkan lebih dulu.
     * Kalau belum ada kegiatan aktif, arahkan ke daftar kegiatan.
     */
    public function index(WeeklyScheduleService $schedule): RedirectResponse
    {
        $user = Auth::user();
        $schedule->syncFor($user);

        $activity = $user->load('activeActivity')->activeActivity;

        return $activity
            ? redirect()->route('activities.show', $activity)
            : redirect()->route('activities.index');
    }
}