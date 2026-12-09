<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Satu kegiatan = satu daftar bawaan (hiking, traveling, camping, dll).
 */
class Activity extends Model
{
    protected $fillable = ['user_id', 'name', 'trip_date', 'is_active', 'weekdays'];

    protected function casts(): array
    {
        return [
            'trip_date' => 'date',
            'is_active' => 'boolean',
            'weekdays' => 'array',
        ];
    }

    public const DAY_NAMES = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    /** Apakah kegiatan ini dijadwalkan berulang pada hari dari tanggal tersebut? */
    public function runsOn(\Carbon\CarbonInterface $date): bool
    {
        return in_array($date->dayOfWeekIso, $this->weekdays ?? [], true);
    }

    /** Contoh: "Setiap Senin, Rabu" atau null kalau tidak berulang. */
    public function weekdayLabel(): ?string
    {
        if (empty($this->weekdays)) {
            return null;
        }

        $names = array_map(fn ($d) => self::DAY_NAMES[$d] ?? null, $this->weekdays);

        return 'Setiap ' . implode(', ', array_filter($names));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Daftar barang yang harus dibawa untuk kegiatan ini. */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'activity_items');
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }

    /** Tanggal perjalanan sudah lewat = kegiatan selesai (perlu diulang dengan tanggal baru). */
    public function isFinished(): bool
    {
        return $this->trip_date->lt(today());
    }

    /** Sedang dipakai untuk scan: ditandai aktif dan belum selesai. */
    public function isCurrent(): bool
    {
        return $this->is_active && ! $this->isFinished();
    }

    /** Jadikan kegiatan ini yang aktif; kegiatan lain milik pengguna yang sama dinonaktifkan. */
    public function activate(): void
    {
        DB::transaction(function () {
            static::where('user_id', $this->user_id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            // Lewat query langsung: kalau model ini sudah is_active=true di memori, update() biasa
            // dianggap tidak ada perubahan padahal baris tadi baru saja dinonaktifkan massal.
            static::whereKey($this->getKey())->update(['is_active' => true]);
            $this->setAttribute('is_active', true);
            $this->syncOriginalAttribute('is_active');
        });
    }

    /**
     * Ulangi kegiatan: daftar barang tetap, tanggal perjalanan diganti (default hari ini).
     * Hasil scan dihitung per tanggal, jadi scan baru mulai dari nol dan riwayat lama tetap tersimpan.
     */
    public function restart(\DateTimeInterface|string|null $date = null): void
    {
        $this->update(['trip_date' => $date ? \Illuminate\Support\Carbon::parse($date)->startOfDay() : today()]);
    }
}