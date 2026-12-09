@props(['name' => '', 'class' => 'h-5 w-5'])
{{-- Pilih ikon sesuai nama barang. Kalau tidak ada yang cocok, pakai ikon paket. --}}
@php
    $n = mb_strtolower($name);
    $map = [
        'cup-soda'   => ['botol', 'minum', 'tumbler', 'gelas'],
        'utensils'   => ['makan', 'sendok', 'piring', 'nesting'],
        'laptop'     => ['laptop', 'notebook pc', 'komputer'],
        'plug-zap'   => ['charger', 'cas ', 'kabel', 'powerbank', 'power bank', 'adaptor'],
        'notebook'   => ['buku tulis', 'catatan', 'agenda'],
        'book-open'  => ['buku'],
        'wallet'     => ['dompet'],
        'tent'       => ['tenda', 'matras', 'sleeping'],
        'shirt'      => ['baju', 'jaket', 'kaos', 'celana', 'seragam'],
        'smartphone' => ['hp', 'ponsel', 'handphone', 'telepon'],
        'headphones' => ['headset', 'earphone', 'earbud', 'headphone'],
        'key-round'  => ['kunci'],
        'umbrella'   => ['payung', 'jas hujan'],
        'camera'     => ['kamera'],
        'flashlight' => ['senter', 'lampu', 'headlamp'],
        'pill'       => ['obat', 'p3k'],
        'glasses'    => ['kacamata'],
        'watch'      => ['jam'],
        'credit-card'=> ['kartu', 'ktp', 'atm'],
    ];
    $icon = 'package';
    foreach ($map as $candidate => $words) {
        foreach ($words as $w) {
            if (str_contains($n . ' ', $w)) { $icon = $candidate; break 2; }
        }
    }
@endphp
<x-dynamic-component :component="'icon.' . $icon" {{ $attributes->merge(['class' => $class]) }} />