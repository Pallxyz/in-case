@php
    $faqs = [
        ['Apa itu InCase?', 'InCase membantu memastikan barang bawaanmu lengkap. Tiap barang ditempeli stiker RFID, lalu dipindai sebelum berangkat dan sebelum pulang. Aplikasi menunjukkan mana yang masih kurang atau belum kembali.'],
        ['Barang apa saja yang bisa dipakai?', 'Apa pun yang bisa ditempeli stiker RFID: tas, jaket, power bank, dompet, buku, laptop, perlengkapan hiking.'],
        ['Apakah perlu alat khusus?', 'Ya. Kamu butuh box pembaca RFID (ESP32 dengan pembaca RFID) yang terhubung ke aplikasi, plus stiker untuk tiap barang.'],
        ['Bisa dipakai untuk kegiatan yang berulang?', 'Bisa. Kegiatan rutin cukup dipilihkan harinya, dan tanggalnya maju sendiri. Kegiatan yang sudah selesai juga bisa diulang dengan tanggal baru, daftar barangnya tetap.'],
        ['Bagaimana kalau ada barang yang tidak kembali?', 'Saat scan pulang, barang yang belum kembali kamu jelaskan: dipinjam, dititipkan, atau hilang. Untuk barang berharga yang hilang, kamu isi kapan dan di mana terakhir terlihat.'],
        ['Apakah datanya aman?', 'Barang, kegiatan, dan riwayat scan hanya bisa dilihat oleh akunmu sendiri.'],
    ];

    $trips = [
        'Traveling' => ['Paspor atau KTP', 'Charger', 'Power bank', 'Dompet', 'Headset', 'Obat pribadi'],
        'Hiking' => ['Tas carrier', 'Jaket', 'Senter', 'P3K', 'Botol minum', 'Sepatu'],
        'Camping' => ['Tenda', 'Matras', 'Lampu', 'Nesting', 'Kompor', 'Sleeping bag'],
        'Akhir pekan' => ['Ransel', 'Laptop', 'Charger', 'Dompet', 'Botol minum', 'Kunci'],
    ];

    $features = [
        ['Daftar bawaan per kegiatan', 'Pilih barang yang harus dibawa untuk tiap kegiatan. Hanya satu kegiatan aktif, jadi setiap scan jelas untuk apa.'],
        ['Jadwal mingguan', 'Kegiatan rutin tinggal dipilihkan harinya. Setelah lewat, tanggalnya maju sendiri ke hari berikutnya.'],
        ['Ulangi kapan saja', 'Kegiatan yang sudah selesai bisa diulang dengan tanggal baru. Daftar barangnya tetap sama.'],
        ['Pengingat pagi dan malam', 'Kalau masih ada barang yang belum dipindai, kamu diingatkan sebelum terlambat.'],
        ['Riwayat dan ekspor', 'Semua scan tersimpan. Unduh sebagai CSV kapan pun kamu perlu.'],
    ];
@endphp

<x-layouts.app>
    <script>document.documentElement.classList.add('js');</script>
    <style>
        @keyframes ic-pop { from { transform: scale(.4); opacity: 0; } 60% { transform: scale(1.14); opacity: 1; } to { transform: scale(1); opacity: 1; } }
        .ic-pop { animation: ic-pop .32s cubic-bezier(.3, 1.4, .5, 1) both; }

        @keyframes ic-line { from { transform: translateY(105%); } to { transform: translateY(0); } }
        @keyframes ic-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes ic-wave { 0%, 100% { opacity: .25; } 50% { opacity: 1; } }
        .ic-line { animation: ic-line .75s cubic-bezier(.2, .8, .2, 1) var(--d, 0s) both; }
        .ic-rise { animation: ic-rise .55s cubic-bezier(.2, .8, .2, 1) var(--d, 0s) both; }
        .ic-wave { animation: ic-wave 1.2s ease-in-out var(--d, 0s) infinite; }
        details[open] > p { animation: ic-rise .35s ease both; }

        /* Muncul saat digulir ke layar (hanya kalau JS aktif) */
        .js [data-reveal] { opacity: 0; transform: translateY(18px); transition: opacity .7s cubic-bezier(.2, .8, .2, 1) var(--d, 0s), transform .7s cubic-bezier(.2, .8, .2, 1) var(--d, 0s); }
        .js [data-reveal].is-in { opacity: 1; transform: none; }
        .js [data-reveal] .ic-tickin { opacity: 0; }
        .js [data-reveal].is-in .ic-tickin { animation: ic-pop .32s cubic-bezier(.3, 1.4, .5, 1) var(--d, 0s) both; }

        @media (prefers-reduced-motion: reduce) {
            .ic-pop, .ic-line, .ic-rise, .ic-wave, details[open] > p { animation: none; }
            .js [data-reveal], .js [data-reveal].is-in { opacity: 1; transform: none; transition: none; }
            .js [data-reveal] .ic-tickin, .js [data-reveal].is-in .ic-tickin { opacity: 1; animation: none; }
        }
    </style>

    {{-- ============ NAVIGASI ============ --}}
    <header class="sticky top-0 z-40 border-b border-border bg-background"
        x-data="{ menu: false }" @keydown.escape.window="menu = false" @resize.window="if (window.innerWidth >= 768) menu = false">
        <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 sm:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" aria-label="InCase, beranda"><x-logo class="text-2xl" /></a>

            <div class="hidden items-center gap-9 text-sm font-medium text-muted-foreground md:flex">
                <a href="#cara-kerja" class="transition-colors hover:text-foreground">Cara kerja</a>
                <a href="#contoh" class="transition-colors hover:text-foreground">Contoh daftar</a>
                <a href="#fitur" class="transition-colors hover:text-foreground">Fitur</a>
                <a href="#faq" class="transition-colors hover:text-foreground">FAQ</a>
            </div>

            <div class="flex items-center gap-1.5">
                <a href="{{ route('login') }}" class="hidden min-h-11 items-center rounded-lg px-3.5 text-sm font-semibold text-foreground hover:bg-muted md:inline-flex">Masuk</a>
                <a href="{{ route('register') }}" class="hidden min-h-11 items-center rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground hover:bg-primary/90 md:inline-flex">Daftar</a>

                {{-- Tombol menu (garis tiga) khusus HP --}}
                <button type="button" @click="menu = !menu" :aria-expanded="menu" aria-controls="menu-seluler"
                    :aria-label="menu ? 'Tutup menu' : 'Buka menu'"
                    class="flex h-11 w-11 items-center justify-center rounded-lg text-foreground hover:bg-muted md:hidden">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16" class="origin-center transition-all duration-200" :class="menu ? 'translate-y-[5px] rotate-45' : ''" />
                        <path d="M4 12h16" class="transition-opacity duration-150" :class="menu ? 'opacity-0' : ''" />
                        <path d="M4 17h16" class="origin-center transition-all duration-200" :class="menu ? '-translate-y-[5px] -rotate-45' : ''" />
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Dropdown HP: turun dari bawah navbar --}}
        <div id="menu-seluler" x-show="menu" x-cloak style="display: none"
            x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="-translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="-translate-y-2 opacity-0"
            class="absolute inset-x-0 top-full border-b border-border bg-background shadow-lg md:hidden">
            <div class="mx-auto flex max-w-6xl flex-col px-5 pb-5 pt-2 sm:px-8">
                <a href="#cara-kerja" @click="menu = false" class="flex min-h-12 items-center border-b border-border text-base font-medium text-foreground">Cara kerja</a>
                <a href="#contoh" @click="menu = false" class="flex min-h-12 items-center border-b border-border text-base font-medium text-foreground">Contoh daftar</a>
                <a href="#fitur" @click="menu = false" class="flex min-h-12 items-center border-b border-border text-base font-medium text-foreground">Fitur</a>
                <a href="#faq" @click="menu = false" class="flex min-h-12 items-center border-b border-border text-base font-medium text-foreground">FAQ</a>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="flex min-h-12 items-center justify-center rounded-lg border border-border text-sm font-semibold text-foreground hover:bg-muted">Masuk</a>
                    <a href="{{ route('register') }}" class="flex min-h-12 items-center justify-center rounded-lg bg-primary text-sm font-semibold text-primary-foreground hover:bg-primary/90">Daftar</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        {{-- ============ HERO: daftar bawaan yang bisa diketuk ============ --}}
        <section class="mx-auto grid max-w-6xl gap-12 px-5 pb-20 pt-12 sm:px-8 sm:pt-16 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:gap-20 lg:pb-28 lg:pt-24">
            <div>
                <h1 class="text-balance text-[2.4rem] font-extrabold leading-[1.06] tracking-[-0.035em] text-foreground sm:text-6xl lg:text-[3.4rem]">
                    <span class="block overflow-hidden pb-1"><span class="ic-line block" style="--d:.05s">Lengkap saat berangkat,</span></span>
                    <span class="block overflow-hidden pb-1"><span class="ic-line block" style="--d:.2s">lengkap saat pulang</span></span>
                </h1>
                <p class="ic-rise mt-6 max-w-md text-pretty text-lg leading-relaxed text-muted-foreground" style="--d:.4s">
                    Tempel stiker RFID di barangmu, dekatkan ke box, dan lihat langsung mana yang belum ikut ke dalam tas.
                </p>
                <div class="ic-rise mt-9 flex flex-col gap-3 sm:flex-row" style="--d:.55s">
                    <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-primary px-7 text-base font-semibold text-primary-foreground hover:bg-primary/90">Buat akun gratis</a>
                    <a href="#cara-kerja" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-input px-7 text-base font-semibold text-foreground hover:bg-muted">Lihat cara kerjanya</a>
                </div>
            </div>

            {{-- Demo --}}
            <div
                x-data="{
                    phase: 'berangkat',
                    items: @js([['Tas carrier', false], ['Jaket', false], ['Power bank', true], ['Botol minum', false], ['Dompet', true], ['Senter', false]]),
                    done: [],
                    fresh: [],
                    start() {
                        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        [0, 1, 2, 3, 4].forEach((i) => setTimeout(() => this.mark(i), reduce ? 0 : 1100 + i * 380));
                    },
                    mark(i) { if (!this.done.includes(i)) { this.done.push(i); this.fresh = [i]; } },
                    toggle(i) {
                        if (this.done.includes(i)) { this.done = this.done.filter((x) => x !== i); this.fresh = []; } else { this.mark(i); }
                    },
                    setPhase(p) { this.phase = p; this.done = [0, 1, 2, 3, 4]; this.fresh = []; },
                    get missing() { return this.items.map((x, i) => [x[0], i]).filter(([n, i]) => !this.done.includes(i)).map(([n]) => n); },
                    get complete() { return this.missing.length === 0; },
                }"
                x-init="start()"
                class="ic-rise w-full max-w-md lg:max-w-none" style="--d:.3s"
            >
                <div class="overflow-hidden rounded-lg border border-input bg-card">
                    {{-- Pilih fase --}}
                    <div class="grid grid-cols-2 border-b border-border text-sm font-semibold" role="tablist" aria-label="Fase scan">
                        <button type="button" role="tab" :aria-selected="phase === 'berangkat'" @click="setPhase('berangkat')"
                            class="min-h-12 border-b-2 transition-colors"
                            :class="phase === 'berangkat' ? 'border-primary text-primary' : 'border-transparent text-muted-foreground hover:text-foreground'">Sebelum berangkat</button>
                        <button type="button" role="tab" :aria-selected="phase === 'pulang'" @click="setPhase('pulang')"
                            class="min-h-12 border-b-2 transition-colors"
                            :class="phase === 'pulang' ? 'border-primary text-primary' : 'border-transparent text-muted-foreground hover:text-foreground'">Sebelum pulang</button>
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="flex items-baseline justify-between gap-3">
                            <p class="text-base font-bold text-foreground">Hiking Gunung</p>
                            <p class="text-sm tabular-nums text-muted-foreground"><span class="font-bold text-foreground" x-text="done.length"></span> dari <span x-text="items.length"></span> barang</p>
                        </div>

                        <ul class="mt-3 divide-y divide-border">
                            <template x-for="(it, i) in items" :key="i">
                                <li>
                                    <button type="button" @click="toggle(i)" :aria-pressed="done.includes(i)"
                                        class="flex min-h-14 w-full items-center gap-3.5 text-left">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition-colors"
                                            :class="done.includes(i) ? 'border-primary bg-primary text-white' : 'border-warning'">
                                            <svg x-show="done.includes(i)" :class="fresh.includes(i) ? 'ic-pop' : ''" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                                        </span>
                                        <span class="flex-1 text-base font-semibold text-foreground" :class="done.includes(i) ? '' : 'text-foreground'" x-text="it[0]"></span>
                                        <span x-show="it[1]" class="rounded bg-muted px-1.5 py-0.5 text-xs font-semibold text-muted-foreground">Berharga</span>
                                        <span x-show="!done.includes(i)" class="text-sm font-semibold text-warning" x-text="phase === 'berangkat' ? 'Belum dipindai' : 'Belum kembali'"></span>
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- Hasil --}}
                    <div class="border-t border-border px-5 py-4 text-sm font-semibold sm:px-6" :class="complete ? 'bg-primary text-white' : 'bg-warning/10 text-foreground'" aria-live="polite">
                        <p x-show="complete" x-text="phase === 'berangkat' ? 'Lengkap. Siap berangkat.' : 'Lengkap. Semuanya sudah pulang.'"></p>
                        <p x-show="!complete"><span x-text="missing.join(', ')"></span> <span class="font-medium text-muted-foreground" x-text="phase === 'berangkat' ? 'belum masuk tas.' : 'belum kembali.'"></span></p>
                    </div>
                </div>
                <p class="mt-3 text-sm text-muted-foreground">Coba ketuk barangnya. Di aplikasi, ketukan ini diganti dekatan stiker ke box.</p>
            </div>
        </section>

        {{-- ============ CARA KERJA: urutan sungguhan ============ --}}
        <section id="cara-kerja" class="scroll-mt-16 border-y border-border bg-muted">
            <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
                <h2 data-reveal class="max-w-2xl text-balance text-3xl font-extrabold leading-[1.1] tracking-[-0.03em] text-foreground sm:text-5xl">
                    Tempel sekali, pindai dua kali
                </h2>

                <ol class="mt-14 grid gap-px overflow-hidden rounded-lg border border-border bg-border md:grid-cols-3">
                    {{-- 1 --}}
                    <li data-reveal class="flex flex-col bg-card">
                        <div class="flex h-44 items-center justify-center border-b border-border bg-background">
                            <div class="flex items-center gap-3 rounded-md border border-input bg-card px-4 py-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded bg-primary text-white"><x-icon.nfc class="h-5 w-5" /></span>
                                <div class="leading-tight">
                                    <p class="text-sm font-bold text-foreground">Botol minum</p>
                                    <p class="font-mono text-xs text-muted-foreground">A4:1C:09:7F</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-sm font-bold text-primary">Langkah 1</p>
                            <h3 class="mt-1 text-xl font-bold tracking-tight text-foreground">Tempel stiker</h3>
                            <p class="mt-2 text-base leading-relaxed text-muted-foreground">Pasang stiker RFID di barang, lalu daftarkan di aplikasi. Cukup sekali per barang.</p>
                        </div>
                    </li>
                    {{-- 2 --}}
                    <li data-reveal style="--d:.12s" class="flex flex-col bg-card">
                        <div class="flex h-44 items-center justify-center border-b border-border bg-background">
                            <div class="relative flex items-center gap-5">
                                <div class="flex h-14 w-14 items-center justify-center rounded-md border border-input bg-card text-primary"><x-icon.nfc class="h-6 w-6" /></div>
                                <div class="flex gap-1" aria-hidden="true">
                                    <span class="ic-wave h-5 w-1 rounded-full bg-primary" style="--d:0s"></span><span class="ic-wave h-7 w-1 rounded-full bg-primary" style="--d:.2s"></span><span class="ic-wave h-9 w-1 rounded-full bg-primary" style="--d:.4s"></span>
                                </div>
                                <div class="flex h-16 w-24 items-end justify-between rounded-md bg-primary p-2.5">
                                    <span class="h-2 w-2 rounded-full bg-white"></span>
                                    <span class="text-xs font-bold text-white">InCase box</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-sm font-bold text-primary">Langkah 2</p>
                            <h3 class="mt-1 text-xl font-bold tracking-tight text-foreground">Pindai sebelum berangkat</h3>
                            <p class="mt-2 text-base leading-relaxed text-muted-foreground">Dekatkan barang ke box. Daftar terisi satu per satu, dan yang kurang langsung terlihat.</p>
                        </div>
                    </li>
                    {{-- 3 --}}
                    <li data-reveal style="--d:.24s" class="flex flex-col bg-card">
                        <div class="flex h-44 items-center justify-center border-b border-border bg-background px-6">
                            <ul class="w-full max-w-[15rem] space-y-2 text-sm font-semibold">
                                <li class="flex items-center gap-2.5"><span class="ic-tickin flex h-5 w-5 items-center justify-center rounded-full bg-primary text-white" style="--d:.7s"><x-icon.check class="h-3 w-3" /></span>Jaket</li>
                                <li class="flex items-center gap-2.5"><span class="ic-tickin flex h-5 w-5 items-center justify-center rounded-full bg-primary text-white" style="--d:1.05s"><x-icon.check class="h-3 w-3" /></span>Dompet</li>
                                <li class="flex items-center gap-2.5 text-warning"><span class="h-5 w-5 rounded-full border-2 border-warning"></span>Senter<span class="ml-auto text-xs">Belum kembali</span></li>
                            </ul>
                        </div>
                        <div class="p-6">
                            <p class="text-sm font-bold text-primary">Langkah 3</p>
                            <h3 class="mt-1 text-xl font-bold tracking-tight text-foreground">Pindai sebelum pulang</h3>
                            <p class="mt-2 text-base leading-relaxed text-muted-foreground">Pindai lagi saat pulang. Barang yang belum kembali muncul, tinggal kamu jelaskan.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        {{-- ============ CONTOH DAFTAR ============ --}}
        <section id="contoh" class="scroll-mt-16 mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-28" x-data="{ tab: 'Traveling' }">
            <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
                <div>
                    <h2 data-reveal class="text-balance text-3xl font-extrabold leading-[1.1] tracking-[-0.03em] text-foreground sm:text-5xl">Ke mana pun perginya, daftarnya sama setiap kali</h2>
                    <p class="mt-5 max-w-sm text-lg leading-relaxed text-muted-foreground">Susun sekali, pakai lagi untuk perjalanan berikutnya. Ini beberapa contoh.</p>
                </div>

                <div>
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Jenis perjalanan">
                        @foreach (array_keys($trips) as $name)
                            <button type="button" role="tab" @click="tab = '{{ $name }}'" :aria-selected="tab === '{{ $name }}'"
                                class="min-h-11 rounded-lg border px-4 text-sm font-semibold transition-colors"
                                :class="tab === '{{ $name }}' ? 'border-primary bg-primary text-white' : 'border-input bg-card text-foreground hover:bg-muted'">{{ $name }}</button>
                        @endforeach
                    </div>

                    @foreach ($trips as $name => $list)
                        <ul x-show="tab === '{{ $name }}'" @if (! $loop->first) x-cloak @endif
                            class="mt-6 grid border-y border-border sm:grid-cols-2 sm:gap-x-10">
                            @foreach ($list as $item)
                                <li class="ic-rise flex min-h-14 items-center gap-3.5 border-b border-border text-base font-semibold text-foreground last:border-b-0 sm:[&:nth-last-child(2)]:border-b-0" style="--d: {{ $loop->index * 0.05 }}s">
                                    <span class="h-5 w-5 shrink-0 rounded border-2 border-input" aria-hidden="true"></span>{{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ FITUR ============ --}}
        <section id="fitur" class="scroll-mt-16 border-t border-border">
            <div class="mx-auto grid max-w-6xl gap-12 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
                <h2 data-reveal class="text-balance text-3xl font-extrabold leading-[1.1] tracking-[-0.03em] text-foreground sm:text-5xl lg:sticky lg:top-28 lg:self-start">Yang membuatnya mudah dipakai tiap hari</h2>

                <div>
                    <dl class="divide-y divide-border border-y border-border">
                        @foreach ($features as [$title, $text])
                            <div data-reveal style="--d: {{ $loop->index * 0.06 }}s" class="py-6">
                                <dt class="text-lg font-bold tracking-tight text-foreground">{{ $title }}</dt>
                                <dd class="mt-1.5 max-w-lg text-base leading-relaxed text-muted-foreground">{{ $text }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    {{-- Kalau ada yang tidak pulang --}}
                    <div data-reveal class="mt-12 rounded-lg border border-input bg-card p-5 sm:p-6">
                        <p class="text-lg font-bold tracking-tight text-foreground">Kalau ada yang tidak pulang</p>
                        <p class="mt-1.5 text-base leading-relaxed text-muted-foreground">Kamu cukup jelaskan ke mana barangnya. Untuk barang berharga, kamu juga catat terakhir terlihat.</p>
                        <div class="mt-5 grid grid-cols-3 overflow-hidden rounded-lg border border-input text-sm font-semibold" aria-hidden="true">
                            <span class="flex min-h-11 items-center justify-center border-r border-input text-muted-foreground">Dipinjam</span>
                            <span class="flex min-h-11 items-center justify-center border-r border-input text-muted-foreground">Dititipkan</span>
                            <span class="flex min-h-11 items-center justify-center bg-primary text-white">Hilang</span>
                        </div>
                        <div class="mt-3 grid grid-cols-[1fr_auto] gap-3 text-sm" aria-hidden="true">
                            <div class="rounded-lg border border-input px-3.5 py-2.5"><span class="block text-xs text-muted-foreground">Terakhir terlihat di</span><span class="font-semibold text-foreground">Warung dekat parkiran</span></div>
                            <div class="rounded-lg border border-input px-3.5 py-2.5"><span class="block text-xs text-muted-foreground">Jam</span><span class="font-semibold tabular-nums text-foreground">12.40</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ FAQ ============ --}}
        <section id="faq" class="scroll-mt-16 border-t border-border bg-muted">
            <div class="mx-auto grid max-w-6xl gap-10 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
                <h2 data-reveal class="text-balance text-3xl font-extrabold leading-[1.1] tracking-[-0.03em] text-foreground sm:text-5xl">Yang sering ditanyakan</h2>

                <div data-reveal class="divide-y divide-border border-y border-border">
                    @foreach ($faqs as [$q, $a])
                        <details class="group">
                            <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-6 text-left text-lg font-semibold text-foreground">
                                {{ $q }}
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-input transition-colors group-open:border-primary group-open:bg-primary group-open:text-white">
                                    <x-icon.chevron-down class="h-4 w-4 transition-transform group-open:rotate-180" />
                                </span>
                            </summary>
                            <p class="max-w-xl pb-6 text-base leading-relaxed text-muted-foreground">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ AJAKAN ============ --}}
        <section class="bg-primary text-primary-foreground">
            <div class="mx-auto flex max-w-6xl flex-col gap-8 px-5 py-20 sm:px-8 sm:py-28 lg:flex-row lg:items-end lg:justify-between">
                <h2 data-reveal class="max-w-2xl text-balance text-4xl font-extrabold leading-[1.05] tracking-[-0.035em] sm:text-6xl">Tasmu lengkap sebelum pintu ditutup</h2>
                <div class="shrink-0">
                    <a href="{{ route('register') }}" class="group inline-flex min-h-14 w-full items-center justify-center gap-2 rounded-lg bg-white px-8 text-base font-bold text-primary hover:bg-secondary lg:w-auto">
                        Buat akun gratis <x-icon.arrow-right class="h-5 w-5 transition-transform group-hover:translate-x-1" />
                    </a>
                    <p class="mt-3 text-sm text-primary-foreground/80">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold underline underline-offset-4">Masuk</a></p>
                </div>
            </div>
        </section>
    </main>

    {{-- ============ FOOTER ============ --}}
    <footer>
        <div class="mx-auto flex max-w-6xl flex-col gap-5 px-5 py-10 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div class="flex items-center gap-3">
                <x-logo class="text-xl" />
                <span>Cek sebelum berangkat, cek lagi sebelum pulang</span>
            </div>
            <p>&copy; {{ date('Y') }} InCase</p>
        </div>
    </footer>

    <script>
        (function () {
            var els = document.querySelectorAll('[data-reveal]');
            if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('is-in'); }); return; }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
            }, { threshold: 0.18, rootMargin: '0px 0px -6% 0px' });
            els.forEach(function (e) { io.observe(e); });
        })();
    </script>
</x-layouts.app>