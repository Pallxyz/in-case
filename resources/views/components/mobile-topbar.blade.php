@props(['title' => 'InCase'])

{{-- Bilah judul untuk HP. Navigasi ada di tab bawah, jadi tidak perlu tombol menu. --}}
<div class="sticky top-0 z-20 flex items-center gap-3 border-b border-border bg-background px-4 py-3 lg:hidden">
    <x-logo class="text-lg" />
    <span class="text-muted-foreground">/</span>
    <span class="truncate text-sm font-semibold text-foreground">{{ \Illuminate\Support\Str::before($title, ' — ') }}</span>
</div>