@php
    // Pesan galat dibuat jelas dan satu bahasa. Email yang diketik tetap ada (old).
    $loginError = $errors->first('email') ?: $errors->first('password');
    if ($loginError === trans('auth.failed')) {
        $loginError = 'Email atau kata sandi belum cocok. Coba lagi atau atur ulang kata sandi.';
    }
@endphp

<x-layouts.auth title="Masuk — InCase" :intro="true" :start-form="(bool) ($loginError || old('email') || session('status') || request()->has('form'))">
    <style>
        @keyframes ic-shake { 10%, 90% { transform: translateX(-1px); } 20%, 80% { transform: translateX(2px); } 30%, 50%, 70% { transform: translateX(-4px); } 40%, 60% { transform: translateX(4px); } }
        .ic-shake { animation: ic-shake .45s cubic-bezier(.36,.07,.19,.97) both; }
        @media (prefers-reduced-motion: reduce) { .ic-shake { animation: none; } }
    </style>

    <div class="w-full max-w-sm">
        <h1 class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl">Masuk</h1>
        <p data-compact-hide class="mt-1.5 text-sm text-muted-foreground">Lanjut cek barang bawaanmu</p>

        @if (session('status'))
            <div class="mt-6 rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-8 flex flex-col gap-5"
              x-data="{ show: false, busy: false }" @submit="busy = true">
            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-foreground">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    autocomplete="username" inputmode="email" autocapitalize="none" spellcheck="false"
                    placeholder="nama@email.com"
                    class="block h-12 w-full rounded-lg border bg-white px-4 text-base text-foreground placeholder:text-muted-foreground/60 transition-colors focus:border-primary focus:outline-none focus:ring-4 focus:ring-primary/15 sm:text-sm">
            </div>

            {{-- Kata sandi + ikon mata --}}
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="password" class="text-sm font-semibold text-foreground">Kata sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-medium text-primary hover:underline">Lupa kata sandi?</a>
                    @endif
                </div>
                <div class="relative {{ $loginError ? 'ic-shake' : '' }}">
                    <input :type="show ? 'text' : 'password'" type="password" id="password" name="password" required
                        autocomplete="current-password" placeholder="Masukkan kata sandi"
                        @if ($loginError) aria-invalid="true" aria-describedby="login-error" @endif
                        class="block h-12 w-full rounded-lg border bg-white pl-4 pr-12 text-base text-foreground placeholder:text-muted-foreground/60 transition-colors focus:outline-none focus:ring-4 sm:text-sm {{ $loginError ? 'border-destructive focus:border-destructive focus:ring-destructive/15' : 'border-input focus:border-primary focus:ring-primary/15' }}">
                    <button type="button" @click="show = !show" :aria-pressed="show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-muted-foreground transition-colors hover:text-foreground focus-visible:text-primary">
                        <span x-show="!show"><x-icon.eye class="h-5 w-5" /></span>
                        <span x-show="show" x-cloak><x-icon.eye-slash class="h-5 w-5" /></span>
                    </button>
                </div>

                @if ($loginError)
                    <p id="login-error" role="alert" class="mt-3 flex items-start gap-2.5 rounded-lg bg-destructive/10 px-3.5 py-3 text-sm font-medium text-destructive">
                        <x-icon.exclamation-triangle class="mt-0.5 h-4 w-4 shrink-0" />
                        {{ $loginError }}
                    </p>
                @endif
            </div>

            <label class="flex items-center gap-3 py-1">
                <input type="checkbox" name="remember" class="h-5 w-5 rounded border-input text-primary focus:ring-2 focus:ring-primary/30">
                <span class="text-sm text-foreground">Ingat saya di perangkat ini</span>
            </label>

            <button type="submit" :disabled="busy"
                class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-primary text-base font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-offset-2 disabled:cursor-wait disabled:opacity-80 sm:text-sm">
                <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3" />
                    <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                </svg>
                <span x-text="busy ? 'Memeriksa…' : 'Masuk'">Masuk</span>
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-muted-foreground">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar sekarang</a>
        </p>
    </div>
</x-layouts.auth>