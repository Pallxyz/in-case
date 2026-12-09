@props(['onDark' => false])

{{-- Logo InCase: tulisan saja. "In" berwarna, "Case" mengikuti warna teks. --}}
<span {{ $attributes->merge(['class' => 'text-xl font-extrabold tracking-tight ' . ($onDark ? 'text-white' : 'text-foreground')]) }}
    aria-label="InCase"><span class="{{ $onDark ? 'text-secondary' : 'text-primary' }}">In</span>Case</span>