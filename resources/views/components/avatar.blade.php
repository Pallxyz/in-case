@props(['user', 'class' => 'h-9 w-9'])
{{-- Foto profil. Kalau belum upload: lingkaran abu-abu dengan siluet orang (seperti WhatsApp). --}}
@if ($user?->avatar)
    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" {{ $attributes->merge(['class' => $class . ' shrink-0 rounded-full object-cover']) }}>
@else
    <span role="img" aria-label="{{ $user?->name ?? 'Profil' }}" {{ $attributes->merge(['class' => $class . ' relative flex shrink-0 items-end justify-center overflow-hidden rounded-full bg-[#dfe5e7]']) }}>
        <svg viewBox="0 0 24 24" fill="#ffffff" class="h-full w-full" aria-hidden="true">
            <circle cx="12" cy="9.2" r="4.2" />
            <path d="M3.5 24c0-5 3.8-8.2 8.5-8.2s8.5 3.2 8.5 8.2z" />
        </svg>
    </span>
@endif