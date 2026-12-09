<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Kegiatan sekolah Abdul Mughni (XI RPL-2, SMKN 1 Kota Cirebon), satu kegiatan per hari
 * karena barang bawaannya beda-beda mengikuti jadwal pelajaran (KBM 2025/2026).
 * Tiap kegiatan aktif otomatis di harinya (jadwal mingguan).
 *
 * Aturan barang:
 *  - Setiap hari ada Lab, jadi Laptop + Charger dibawa tiap hari (MKK, PKK, Desain Grafis, Lab).
 *  - Buku paket dan buku tulis dipisah (masing-masing satu stiker), per mapel, supaya kalau buku
 *    tulis dikumpulin guru atau hilang, bisa dicatat sendiri di Cek Pulang.
 *    Yang punya buku paket: B. Indonesia, Sejarah Indonesia, Matematika, PAI, PPKn.
 *    B. Inggris cuma buku tulis. Jumat (BK) tidak bawa buku.
 *  - PJOK: baju olahraga tidak ditempeli RFID (bisa kecuci), jadi tidak masuk daftar.
 *  - Dompet didaftarkan tapi tidak masuk daftar wajib (kadang dibawa). Kalau dipindai,
 *    tampil sebagai "di luar daftar".
 *
 * UID RFID di sini PALSU (khusus demo). Untuk scan sungguhan, ganti lewat halaman Barang.
 * UID yang sudah terisi tidak ditimpa.
 *
 * Akun harus sudah ada. Aman dijalankan berulang kali.
 *
 * Jalankan: php artisan db:seed --class=SekolahAbdulSeeder
 */
class SekolahAbdulSeeder extends Seeder
{
    /** [nama, barang berharga?, UID RFID palsu] */
    private const ITEMS = [
        'Botol Minum' => [false, 'FAKE:AB:01:10:C1'],
        'Tempat Makan' => [false, 'FAKE:AB:02:20:C2'],
        'Laptop' => [true, 'FAKE:AB:03:30:C3'],
        'Charger Laptop' => [false, 'FAKE:AB:04:40:C4'],
        'Buku Paket Matematika' => [false, 'FAKE:AB:11:01:D1'],
        'Buku Tulis Matematika' => [false, 'FAKE:AB:12:02:D2'],
        'Buku Paket PAI' => [false, 'FAKE:AB:13:03:D3'],
        'Buku Tulis PAI' => [false, 'FAKE:AB:14:04:D4'],
        'Buku Paket Sejarah Indonesia' => [false, 'FAKE:AB:15:05:D5'],
        'Buku Tulis Sejarah Indonesia' => [false, 'FAKE:AB:16:06:D6'],
        'Buku Tulis B. Inggris' => [false, 'FAKE:AB:17:07:D7'], // B. Inggris cuma buku tulis
        'Buku Paket B. Indonesia' => [false, 'FAKE:AB:18:08:D8'],
        'Buku Tulis B. Indonesia' => [false, 'FAKE:AB:19:09:D9'],
        'Buku Paket PPKn' => [false, 'FAKE:AB:1A:0A:DA'],
        'Buku Tulis PPKn' => [false, 'FAKE:AB:1B:0B:DB'],
        'Dompet' => [true, 'FAKE:AB:0B:B0:CB'],
    ];

    private const ALWAYS = ['Botol Minum', 'Tempat Makan', 'Laptop', 'Charger Laptop'];

    /** hari (1 = Senin ... 5 = Jumat) => [nama kegiatan, barang tambahan di luar ALWAYS] */
    private const DAYS = [
        1 => ['Sekolah Senin', ['Buku Paket Matematika', 'Buku Tulis Matematika', 'Buku Paket PAI', 'Buku Tulis PAI']],
        2 => ['Sekolah Selasa', ['Buku Tulis B. Inggris', 'Buku Paket Sejarah Indonesia', 'Buku Tulis Sejarah Indonesia']],
        3 => ['Sekolah Rabu', ['Buku Paket B. Indonesia', 'Buku Tulis B. Indonesia']], // PJOK: praktek lapangan
        4 => ['Sekolah Kamis', ['Buku Paket PPKn', 'Buku Tulis PPKn']],
        5 => ['Sekolah Jumat', []],                                                     // BK santai, tanpa buku
    ];

    public function run(): void
    {
        $user = User::where('email', 'abdul@incase.test')->first();

        if (! $user) {
            $this->command?->error('User abdul@incase.test belum ada. Daftar dulu, lalu jalankan seeder ini lagi.');

            return;
        }

        // Barang dari versi seeder sebelumnya (buku tulis umum / buku sepaket) diganti yang per mapel.
        Item::where('user_id', $user->id)->whereIn('name', [
            'Buku Tulis', 'Buku Matematika', 'Buku B. Indonesia', 'Buku Sejarah Indonesia',
            'Buku PAI', 'Buku PPKn', 'Buku B. Inggris',
        ])->get()->each(fn (Item $i) => $i->delete());

        $items = [];
        foreach (self::ITEMS as $name => [$valuable, $uid]) {
            $item = Item::firstOrCreate(
                ['user_id' => $user->id, 'name' => $name],
                ['rfid_uid' => $uid, 'is_valuable' => $valuable, 'quantity' => 1, 'status' => 'active'],
            );

            // Barang lama yang belum punya RFID dikasih UID palsu; yang sudah punya dibiarkan.
            if (! $item->rfid_uid && ! Item::where('rfid_uid', $uid)->exists()) {
                $item->update(['rfid_uid' => $uid]);
            }

            $items[$name] = $item;
        }

        // Kegiatan tunggal "Sekolah" (Senin-Jumat) dari versi seeder sebelumnya diganti per hari.
        Activity::where('user_id', $user->id)->where('name', 'Sekolah')->get()
            ->each(fn (Activity $a) => $a->delete());

        $nearest = null;

        foreach (self::DAYS as $day => [$name, $extra]) {
            $date = today()->isoWeekday() === $day ? today() : today()->next($day % 7);

            $activity = Activity::firstOrCreate(
                ['user_id' => $user->id, 'name' => $name],
                ['trip_date' => $date],
            );

            $activity->update(['weekdays' => [$day], 'trip_date' => $date]);
            $activity->items()->sync(
                collect([...self::ALWAYS, ...$extra])->map(fn ($n) => $items[$n]->id)->all()
            );

            if (! $nearest || $date->lt($nearest->trip_date)) {
                $nearest = $activity;
            }
        }

        // Yang paling dekat (hari ini kalau hari sekolah) langsung aktif.
        $nearest?->activate();

        $this->command?->info('Kegiatan sekolah untuk ' . $user->name . ' siap: ' . count(self::DAYS) . ' hari, ' . count($items) . ' barang.');
    }
}