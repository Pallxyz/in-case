{{--
    Panel identitas halaman masuk/daftar.
    - HP: tampilan sambutan ada di layouts/auth (gambar penuh, lalu sambutan, lalu form).
    - Layar lebar: panel biru penuh di kiri dengan contoh daftar bawaan yang dicentang satu per satu.
--}}
<style>
    @keyframes ic-bob { 0%, 100% { transform: translateY(-2px); } 50% { transform: translateY(3px); } }
    .ic-bob { display: inline-flex; animation: ic-bob 1.4s ease-in-out infinite; }
    @media (prefers-reduced-motion: reduce) { .ic-bob { animation: none; } }
    @keyframes ic-tick { from { transform: scale(0.4); opacity: 0; } 60% { transform: scale(1.12); opacity: 1; } to { transform: scale(1); opacity: 1; } }
    @keyframes ic-row { from { background-color: transparent; } to { background-color: rgb(16 110 190 / 0.07); } }
    .ic-tick { opacity: 0; animation: ic-tick .35s cubic-bezier(.3,1.4,.5,1) forwards; animation-delay: var(--d, 0s); }
    .ic-row { animation: ic-row .4s ease forwards; animation-delay: var(--d, 0s); }
    @media (prefers-reduced-motion: reduce) { .ic-tick { animation: none; opacity: 1; } .ic-row { animation: none; background-color: rgb(16 110 190 / 0.07); } }
</style>

{{-- Layar lebar --}}
<aside class="relative hidden h-full flex-col justify-between bg-primary p-12 text-white lg:flex xl:p-16">
    <x-logo :on-dark="true" />

    <div>
        <h2 class="max-w-md text-balance text-4xl font-bold leading-tight tracking-tight xl:text-[2.75rem]">
            Cek sebelum berangkat, cek lagi sebelum pulang
        </h2>
        <p class="mt-4 max-w-sm text-pretty text-base leading-relaxed text-white/80">
            Pindai barangmu ke box supaya tas selalu lengkap, di perjalanan apa pun.
        </p>

        {{-- Contoh daftar bawaan: tiga barang sudah terpindai, satu belum --}}
        <div class="mt-10 w-full max-w-sm rounded-lg bg-white p-5 text-foreground" aria-hidden="true">
            <p class="text-sm font-bold">Hiking Ciremai</p>
            <p class="text-xs text-muted-foreground">3 dari 4 barang sudah terpindai</p>
            <ul class="mt-4 space-y-1.5 text-sm">
                @foreach ([['Botol minum', '.5s'], ['Charger', '1s'], ['Jaket', '1.5s']] as [$label, $delay])
                    <li class="ic-row -mx-2 flex items-center gap-3 rounded-md px-2 py-1.5" style="--d: {{ $delay }}">
                        <span class="ic-tick flex h-5 w-5 items-center justify-center rounded-full bg-primary text-white" style="--d: {{ $delay }}">
                            <x-icon.check class="h-3 w-3" />
                        </span>
                        {{ $label }}
                    </li>
                @endforeach
                <li class="-mx-2 flex items-center gap-3 rounded-md px-2 py-1.5 font-semibold">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-warning"></span>
                    Senter
                    <span class="ml-auto text-xs font-medium text-warning">Belum dipindai</span>
                </li>
            </ul>
        </div>
    </div>
</aside>