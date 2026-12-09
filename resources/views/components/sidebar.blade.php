@php
    $user = auth()->user();

    $navItems = [];

    $navItems[] = [
        'icon' => 'calendar-check',
        'label' => 'Kegiatan',
        'href' => route('activities.index'),
        'active' => request()->routeIs('activities.*'),
    ];

    $navItems[] = [
        'icon' => 'package',
        'label' => 'Barang',
        'href' => route('items.index'),
        'active' => request()->routeIs('items.*'),
    ];

    $navItems[] = [
        'icon' => 'upc-scan',
        'label' => 'Pindai',
        'href' => route('scan-history.index'),
        'active' => request()->routeIs('scan-history.*'),
    ];
@endphp

{{-- ============ SIDEBAR DESKTOP (layar lebar) ============ --}}
<aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col border-r border-border bg-card lg:flex">
    <a href="{{ route('activities.index') }}" class="flex h-16 shrink-0 items-center gap-2.5 border-b border-border px-6">
        <x-logo />
    </a>

    <nav data-follow="y" class="relative flex-1 space-y-1 overflow-y-auto px-4 py-6">
        {{-- Latar yang mengikuti mouse --}}
        <span data-follow-bar aria-hidden="true" class="pointer-events-none absolute left-4 right-4 top-0 rounded-xl opacity-0 transition-[transform,height,background-color,opacity] duration-200 ease-out motion-reduce:transition-none"></span>
        @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}" data-follow-item @if ($item['active']) aria-current="page" @endif
                class="group relative flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors duration-200 {{ $item['active'] ? 'text-primary' : 'text-muted-foreground hover:text-foreground' }}">
                <x-nav-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                <span class="flex-1 truncate">{{ $item['label'] }}</span>
                @if (!empty($item['badge']))
                    <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-destructive px-1.5 text-[11px] font-semibold text-white">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="border-t border-border p-4">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-2 py-2 transition-colors hover:bg-muted">
            <x-avatar :user="$user" class="h-9 w-9" />
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-foreground">{{ $user->name }}</p>
                <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
            </div>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit"
                class="flex w-full items-center justify-center rounded-xl px-3.5 py-2.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-destructive/10 hover:text-destructive">
                Keluar
            </button>
        </form>
    </div>
</aside>

{{-- ============ NAV BAWAH (hanya HP/tablet; di layar lebar pakai sidebar) ============ --}}
@php
    $tabs = [
        ['icon' => 'calendar-check', 'label' => 'Kegiatan', 'href' => route('activities.index'), 'active' => request()->routeIs('activities.*', 'dashboard')],
        ['icon' => 'package', 'label' => 'Barang', 'href' => route('items.index'), 'active' => request()->routeIs('items.*')],
        ['icon' => 'upc-scan', 'label' => 'Pindai', 'href' => route('scan-history.index'), 'active' => request()->routeIs('scan-history.*')],
        ['icon' => 'circle-user-round', 'label' => 'Profil', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.*')],
    ];
@endphp
<nav class="fixed inset-x-0 bottom-0 z-40 lg:hidden" aria-label="Menu utama"
    style="padding-bottom: env(safe-area-inset-bottom); background: linear-gradient(var(--card), var(--card)) bottom / 100% env(safe-area-inset-bottom) no-repeat">
    <div data-follow="circle" class="relative">
        {{-- Latar bar: garis atasnya melekuk halus di bawah bulatan (digambar ulang oleh script saat bulatan bergerak) --}}
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full overflow-visible" fill="none">
            <path data-notch-fill fill="var(--card)" />
            <path data-notch-line stroke="var(--border)" stroke-width="1" />
        </svg>

        {{-- Bulatan biru: melayang di atas lekukan, ikut mouse, kembali ke tab aktif saat mouse keluar --}}
        <span data-follow-bar aria-hidden="true"
            class="pointer-events-none absolute left-0 top-0 h-11 w-11 rounded-full bg-primary opacity-0 ring-[3px] ring-card transition-opacity duration-200"></span>

        <ul class="relative mx-auto grid max-w-md grid-cols-4">
            @foreach ($tabs as $tab)
                <li data-follow-item>
                    <a href="{{ $tab['href'] }}" @if ($tab['active']) aria-current="page" @endif
                        class="group relative flex min-h-14 flex-col items-center justify-center gap-0.5 py-1.5 text-[11px] font-semibold transition-colors duration-200 {{ $tab['active'] ? 'text-primary' : 'text-muted-foreground hover:text-foreground' }}">
                        <span data-follow-icon class="flex h-7 w-14 items-center justify-center transition-[color,translate] duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] group-data-[under]:-translate-y-7 group-data-[under]:text-white">
                            @if ($tab['icon'] === 'circle-user-round')
                                <x-avatar :user="auth()->user()" class="h-6 w-6 ring-2 {{ $tab['active'] ? 'ring-primary' : 'ring-transparent' }} group-data-[under]:ring-white" />
                            @else
                                <x-nav-icon :name="$tab['icon']" class="h-5 w-5" />
                            @endif
                        </span>
                        {{ $tab['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>

<script>
    (function () {
        var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* ---------- Sidebar desktop: latar yang mengikuti mouse ---------- */
        document.querySelectorAll('[data-follow="y"]').forEach(function (root) {
            var bar = root.querySelector('[data-follow-bar]');
            var items = Array.prototype.slice.call(root.querySelectorAll('[data-follow-item]'));
            if (!bar || !items.length) return;
            var activeIdx = items.findIndex(function (el) { return el.matches('[aria-current]'); });
            var ACTIVE = 'color-mix(in srgb, var(--primary) 10%, transparent)', HOVER = 'var(--muted)';

            function place(idx, offset) {
                var el = items[idx];
                if (!el) return;
                bar.style.height = el.offsetHeight + 'px';
                bar.style.transform = 'translateY(' + (el.offsetTop + (offset || 0)) + 'px)';
                bar.style.backgroundColor = idx === activeIdx ? ACTIVE : HOVER;
                bar.style.opacity = '1';
            }
            function rest() { if (activeIdx >= 0) place(activeIdx, 0); else bar.style.opacity = '0'; }

            bar.style.transition = 'none';
            rest();
            void bar.offsetWidth;
            bar.style.transition = '';

            root.addEventListener('pointermove', function (e) {
                if (e.pointerType !== 'mouse') return;
                var idx = items.findIndex(function (el) { return el.contains(e.target); });
                if (idx < 0) { rest(); return; }
                var r = items[idx].getBoundingClientRect();
                place(idx, Math.max(-8, Math.min(8, (e.clientY - (r.top + r.height / 2)) * 0.2)));
            });
            root.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') rest(); });
            window.addEventListener('resize', rest);
        });

        /* ---------- Nav bawah: bulatan + lekukan bar dengan gerak pegas ---------- */
        document.querySelectorAll('[data-follow="circle"]').forEach(function (root) {
            var bar = root.querySelector('[data-follow-bar]');
            var fill = root.querySelector('[data-notch-fill]');
            var line = root.querySelector('[data-notch-line]');
            var items = Array.prototype.slice.call(root.querySelectorAll('[data-follow-item]'));
            if (!bar || !items.length) return;

            var R = 22, CY = -8, HW = 48, DEPTH = 20;       // jari-jari bulatan, tinggi pusatnya, lebar & dalam lekukan
            var activeIdx = items.findIndex(function (el) { return el.querySelector('[aria-current]'); });
            var storeKey = 'incase-follow-circle';
            var st = { x: 0, d: 0, s: 1 }, vel = { x: 0, d: 0, s: 0 }, tg = { x: 0, d: 0, s: 1 };
            var raf = null, pending = null;

            function cxOf(i) {
                var a = items[i].querySelector('a'), icon = items[i].querySelector('[data-follow-icon]');
                return a.offsetLeft + icon.offsetLeft + icon.offsetWidth / 2;
            }

            function draw() {
                var W = root.offsetWidth, H = root.offsetHeight;
                var cx = Math.max(HW, Math.min(W - HW, st.x)), d = Math.max(0, st.d);
                var top = 'M0,0 H' + (cx - HW)
                    + ' C' + (cx - HW * 0.45) + ',0 ' + (cx - HW * 0.55) + ',' + d + ' ' + cx + ',' + d
                    + ' C' + (cx + HW * 0.55) + ',' + d + ' ' + (cx + HW * 0.45) + ',0 ' + (cx + HW) + ',0 H' + W;
                line.setAttribute('d', top);
                fill.setAttribute('d', top + ' V' + H + ' H0 Z');
                bar.style.transform = 'translate(' + (st.x - R) + 'px,' + (CY - R) + 'px) scale(' + st.s + ')';
            }

            function step() {
                var moving = false;
                [['x', 0.15, 0.62], ['d', 0.2, 0.6], ['s', 0.25, 0.6]].forEach(function (c) {
                    var k = c[0];
                    vel[k] = (vel[k] + (tg[k] - st[k]) * c[1]) * c[2];
                    st[k] += vel[k];
                    if (Math.abs(tg[k] - st[k]) > 0.05 || Math.abs(vel[k]) > 0.02) moving = true;
                    else { st[k] = tg[k]; vel[k] = 0; }
                });
                // Ikon tab tujuan baru berubah putih saat bulatan sudah hampir sampai.
                if (pending !== null && Math.abs(tg.x - st.x) < 36) { mark(pending); pending = null; }
                draw();
                raf = moving ? requestAnimationFrame(step) : null;
            }

            function go(x, d, s, visible, idx) {
                tg.x = x; tg.d = d; tg.s = s;
                if (idx !== undefined) {
                    // Ikon lama langsung kembali berwarna; ikon tujuan menunggu bulatan datang.
                    var cur = items.findIndex(function (it) { return it.querySelector('a[data-under]'); });
                    if (cur !== idx) { mark(-1); pending = idx; }
                }
                bar.style.opacity = visible ? '1' : '0';
                if (reduce) { st.x = x; st.d = d; st.s = s; draw(); return; }
                if (!raf) raf = requestAnimationFrame(step);
            }

            function mark(idx) {
                pending = null;
                items.forEach(function (it, i) { it.querySelector('a').toggleAttribute('data-under', i === idx); });
            }

            function rest() {
                if (activeIdx >= 0) go(cxOf(activeIdx), DEPTH, 1, true, activeIdx);
                else { mark(-1); go(tg.x, 0, 1, false); }
            }

            // Awal: mulai dari tab sebelumnya (kalau ada), lalu meluncur ke tab sekarang.
            var prev = null;
            try { prev = parseInt(sessionStorage.getItem(storeKey), 10); } catch (e) {}
            var startIdx = activeIdx;
            if (activeIdx >= 0 && !isNaN(prev) && prev >= 0 && prev < items.length && prev !== activeIdx) startIdx = prev;
            if (startIdx >= 0) { st.x = tg.x = cxOf(startIdx); st.d = tg.d = DEPTH; } else { st.d = tg.d = 0; }
            draw();
            if (activeIdx >= 0) bar.style.opacity = '1';
            rest();
            try { sessionStorage.setItem(storeKey, String(activeIdx)); } catch (e) {}

            root.addEventListener('pointermove', function (e) {
                if (e.pointerType !== 'mouse') return;
                var idx = items.findIndex(function (el) { return el.contains(e.target); });
                if (idx < 0) { rest(); return; }
                var r = items[idx].getBoundingClientRect();
                var off = Math.max(-8, Math.min(8, (e.clientX - (r.left + r.width / 2)) * 0.2));
                go(cxOf(idx) + off, DEPTH, idx === activeIdx ? 1 : 0.92, true, idx);
            });
            root.addEventListener('pointerdown', function (e) {
                if (e.pointerType !== 'mouse') return;
                var idx = items.findIndex(function (el) { return el.contains(e.target); });
                if (idx >= 0) { tg.s = 0.82; if (!raf && !reduce) raf = requestAnimationFrame(step); }
            });
            root.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') rest(); });

            // Tidak ada penundaan saat klik: halaman langsung dimuat, lalu di halaman baru bulatan
            // meluncur dari tab sebelumnya (disimpan di sessionStorage) ke tab sekarang.

            window.addEventListener('resize', function () {
                if (activeIdx >= 0) { st.x = tg.x = cxOf(activeIdx); }
                draw();
            });
            window.addEventListener('load', function () { rest(); });
        });
    })();
</script>