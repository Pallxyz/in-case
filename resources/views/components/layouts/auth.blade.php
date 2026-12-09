<!DOCTYPE html>
<html lang="id" class="bg-background">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <title>{{ $title ?? 'InCase' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased lg:h-screen lg:overflow-hidden">
    @php
        $intro = $intro ?? false;          // HP: layar penuh, sambutan, lalu form (hanya halaman masuk)
        $startForm = $startForm ?? false;  // langsung membuka form (mis. setelah salah sandi)
        $back = $back ?? route('home');
    @endphp

    @if ($intro)
    <style>
        @media (max-width: 1023.98px) {
            /* Tahap 1 dan 2 digerakkan gulir, dan berhenti per tahap */
            html.ia-snap { scroll-snap-type: y mandatory; }
            .ia-snap-pt { scroll-snap-align: start; scroll-snap-stop: always; }

            /* Form: layar tersendiri yang menggeser masuk dari kanan, tanpa memuat halaman */
            #ia-form {
                position: fixed; inset: 0; z-index: 40; overflow-y: auto; overscroll-behavior: contain;
                transform: translateX(100%); visibility: hidden;
                transition: transform .4s cubic-bezier(.22, .8, .2, 1), visibility 0s linear .4s;
            }
            #ia-form.ia-open { transform: none; visibility: visible; transition: transform .4s cubic-bezier(.22, .8, .2, 1), visibility 0s; }
            #ia-form.ia-instant { transition: none !important; }

            /* Layar di belakangnya ikut bergeser sedikit (efek kedalaman) */
            #ia-hero, #ia-welcome { transition: translate .4s cubic-bezier(.22, .8, .2, 1); }
            html.ia-form-open #ia-hero, html.ia-form-open #ia-welcome { translate: -22% 0; }
            html.ia-instant #ia-hero, html.ia-instant #ia-welcome { transition: none !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            #ia-form, #ia-form.ia-open, #ia-hero, #ia-welcome { transition: none !important; }
        }
    </style>
    @endif

    <style>
        /* Layar HP pendek (mis. jendela emulator kecil): semuanya dipadatkan supaya form muat tanpa gulir */
        @media (max-width: 1023.98px) and (max-height: 700px) {
            #ia-form > div:first-child { padding-top: .75rem; }
            #ia-form > div:first-child > :is(button, a) { height: 2.5rem; width: 2.5rem; }
            #ia-form main { padding-top: .5rem; padding-bottom: 1rem; }
            #ia-form h1 { font-size: 1.5rem; line-height: 1.2; }
            #ia-form [data-compact-hide] { display: none; }
            #ia-form form { margin-top: 1rem !important; gap: .75rem !important; }
            #ia-form form input:not([type=checkbox]), #ia-form form button[type=submit] { height: 2.75rem; }
            #ia-form form label { margin-bottom: .25rem; }
            #ia-form main p.mt-8 { margin-top: 1rem; }
            #ia-welcome > div { padding-top: 1.25rem; }
            #ia-welcome h1 { font-size: 1.35rem; }
            #ia-welcome [data-compact-hide] { display: none; }
            #ia-welcome #ia-go { margin-top: 1rem; height: 3rem; }
            #ia-welcome p.mt-5 { margin-top: .75rem; }
            #ia-splash { padding-bottom: 1.5rem; }
        }
    </style>

    <div class="flex min-h-screen flex-col lg:grid lg:h-screen lg:grid-cols-2">
        <x-auth-illustration />

        @if ($intro)
            {{-- Tahap 1: gambar penuh dengan nama InCase di bawah. Tahap 2: gambar mengecil, muncul slogan dan tombol. --}}
            <div id="ia-hero" class="fixed inset-x-0 top-0 z-30 h-[100svh] overflow-hidden bg-primary text-white will-change-transform lg:hidden">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="h-full max-h-[22rem] w-full max-w-[24rem]"><x-auth-hero-art /></div>
                </div>
                <div id="ia-splash" class="absolute inset-x-0 bottom-0 flex flex-col items-center gap-4 pb-10">
                    <span class="ic-bob text-white/80"><x-icon.chevron-up class="h-6 w-6" /></span>
                    <x-logo :on-dark="true" class="text-4xl" />
                </div>
            </div>

            <div id="ia-welcome" class="pointer-events-none fixed inset-x-0 z-20 opacity-0 lg:hidden" style="top: 52svh">
                <div class="mx-auto w-full max-w-md px-6 pt-8">
                    <h1 class="text-balance text-[1.75rem] font-extrabold leading-tight tracking-[-0.03em] text-foreground sm:text-3xl">
                        Cek sebelum berangkat, cek lagi sebelum pulang
                    </h1>
                    <p data-compact-hide class="mt-3 text-base leading-relaxed text-muted-foreground">Pindai barangmu supaya tas selalu lengkap, di perjalanan apa pun</p>
                    <button type="button" id="ia-go"
                        class="mt-7 inline-flex h-14 w-full items-center justify-center rounded-lg bg-primary text-base font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                        Masuk
                    </button>
                    <p class="mt-5 text-center text-sm text-muted-foreground">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar sekarang</a>
                    </p>
                </div>
            </div>

            {{-- Ruang gulir untuk tahap 1 dan 2 (HP). Form bukan bagian dari gulir. --}}
            <div id="ia-spacer" class="relative shrink-0 lg:hidden" style="height: 190svh" aria-hidden="true"></div>
        @endif

        {{-- Form --}}
        <div id="ia-form" @if ($intro) data-intro class="{{ $startForm ? 'ia-open ia-instant ' : '' }}flex min-w-0 flex-col bg-background lg:h-screen lg:overflow-y-auto" @else class="relative flex min-h-[100svh] min-w-0 flex-1 flex-col bg-background lg:h-screen lg:min-h-0 lg:overflow-y-auto" @endif>
            <div class="px-6 pt-5 sm:px-12 lg:hidden">
                @if ($intro)
                    <button type="button" id="ia-back" aria-label="Kembali"
                        class="flex h-11 w-11 items-center justify-center rounded-lg border border-border bg-card text-foreground hover:bg-muted">
                        <x-icon.chevron-left class="h-5 w-5" />
                    </button>
                @else
                    <a href="{{ $back }}" aria-label="Kembali"
                        class="flex h-11 w-11 items-center justify-center rounded-lg border border-border bg-card text-foreground hover:bg-muted">
                        <x-icon.chevron-left class="h-5 w-5" />
                    </a>
                @endif
            </div>

            <main class="flex flex-1 items-start justify-center px-6 pb-12 pt-6 sm:px-12 sm:pt-8 lg:items-center lg:py-12">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        // Fokus otomatis hanya di layar lebar; di HP keyboard akan menutupi layar sambutan.
        if (window.matchMedia('(min-width: 1024px)').matches) {
            var first = document.querySelector('main input:not([type=hidden]):not([type=checkbox])');
            if (first) first.focus();
        }
    </script>

    @if ($intro)
    <script>
        // HP: dua tahap digerakkan gulir (y = 0 gambar penuh, y = s1 gambar setengah + slogan).
        // Tombol Masuk membuka form sebagai layar yang menggeser masuk, tanpa memuat halaman.
        (function () {
            var root = document.documentElement;
            var hero = document.getElementById('ia-hero');
            var welcome = document.getElementById('ia-welcome');
            var splash = document.getElementById('ia-splash');
            var spacer = document.getElementById('ia-spacer');
            var form = document.getElementById('ia-form');
            var go = document.getElementById('ia-go');
            var back = document.getElementById('ia-back');
            if (!hero || !welcome || !spacer || !form) return;

            var lg = window.matchMedia('(min-width: 1024px)');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var H = 0, s1 = 0, hh = 0, lastW = 0, ticking = false, stops = null, open = false;
            var startForm = {{ $startForm ? 'true' : 'false' }};

            function clamp(v) { return Math.min(1, Math.max(0, v)); }
            function measure() {
                H = window.innerHeight; lastW = window.innerWidth;
                s1 = Math.round(H * 0.9); hh = Math.round(H * (H < 640 ? 0.42 : 0.52));
                spacer.style.height = (H + s1) + 'px';
                welcome.style.top = hh + 'px';
                if (!stops) {
                    stops = [document.createElement('div'), document.createElement('div')];
                    stops.forEach(function (m) { m.className = 'ia-snap-pt'; m.style.cssText = 'position:absolute;left:0;width:1px;height:1px;'; spacer.appendChild(m); });
                }
                stops[0].style.top = '0px'; stops[1].style.top = s1 + 'px';
                root.classList.toggle('ia-snap', !reduce && !open);
            }
            function paint() {
                ticking = false;
                if (lg.matches) return;
                var p1 = clamp(window.scrollY / s1);
                hero.style.height = (H - p1 * (H - hh)) + 'px';
                hero.style.borderBottomLeftRadius = hero.style.borderBottomRightRadius = (28 * p1) + 'px';
                splash.style.opacity = String(clamp(1 - p1 * 2.4));
                welcome.style.opacity = String(clamp((p1 - 0.55) / 0.45));
                welcome.style.transform = 'translateY(' + ((1 - clamp((p1 - 0.4) / 0.6)) * 28) + 'px)';
                welcome.style.pointerEvents = (p1 > 0.9 && !open) ? 'auto' : 'none';
            }
            function request() { if (!ticking) { ticking = true; requestAnimationFrame(paint); } }
            function to(y, smooth) { window.scrollTo({ top: y, behavior: smooth && !reduce ? 'smooth' : 'auto' }); }

            function setOpen(v, fromPop) {
                if (open === v) return;
                open = v;
                form.classList.toggle('ia-open', v);
                root.classList.toggle('ia-form-open', v);
                root.style.overflow = v ? 'hidden' : '';
                root.classList.toggle('ia-snap', !reduce && !v);
                if (v && !fromPop) { try { history.pushState({ ia: 1 }, ''); } catch (e) {} }
                if (!v && !fromPop && history.state && history.state.ia) { try { history.back(); } catch (e) {} }
                paint();
            }

            measure();
            // Mulai dari tahap 1; kalau langsung ke form, tahap 2 ada di belakangnya.
            if (!lg.matches && (startForm || reduce)) { window.scrollTo(0, s1); }
            if (startForm) {
                open = true; root.classList.add('ia-form-open', 'ia-instant'); root.style.overflow = 'hidden'; root.classList.remove('ia-snap');
                requestAnimationFrame(function () { requestAnimationFrame(function () { form.classList.remove('ia-instant'); root.classList.remove('ia-instant'); }); });
                try { history.pushState({ ia: 1 }, ''); } catch (e) {}
            }
            paint();

            window.addEventListener('scroll', request, { passive: true });
            window.addEventListener('resize', function () { if (window.innerWidth !== lastW) { measure(); request(); } });
            window.addEventListener('popstate', function () { setOpen(false, true); });

            hero.addEventListener('click', function () { if (!open && window.scrollY < s1 * 0.5) to(s1, true); });
            if (go) go.addEventListener('click', function () { setOpen(true); });
            if (back) back.addEventListener('click', function () { setOpen(false); });
        })();
    </script>
    @endif
</body>
</html>