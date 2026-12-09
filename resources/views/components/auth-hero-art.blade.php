{{-- Ilustrasi layar sambutan (milik sendiri): ransel dengan daftar bawaan yang dicentang --}}
<style>
    @keyframes ic-twinkle { 0%, 100% { opacity: .35; transform: scale(.8); } 50% { opacity: 1; transform: scale(1.1); } }
    @keyframes ic-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    @keyframes ic-art-in { from { opacity: 0; transform: translateY(18px) scale(.96); } to { opacity: 1; transform: none; } }
    .ic-twinkle { transform-box: fill-box; transform-origin: center; animation: ic-twinkle 2.8s ease-in-out var(--d, 0s) infinite; }
    .ic-float { animation: ic-float 4.5s ease-in-out infinite; }
    .ic-art-in { animation: ic-art-in .7s cubic-bezier(.2,.8,.2,1) .1s both; }
    .ic-art-tick { transform-box: fill-box; transform-origin: center; opacity: 0; animation: ic-tick .35s cubic-bezier(.3,1.4,.5,1) forwards; animation-delay: var(--d, 0s); }
    @media (prefers-reduced-motion: reduce) { .ic-twinkle, .ic-float, .ic-art-in { animation: none; } .ic-art-tick { animation: none; opacity: 1; } }
</style>
<svg viewBox="10 20 340 250" class="h-full w-full overflow-visible" role="img" aria-label="Ransel dengan daftar bawaan yang sudah dicentang">
    {{-- awan --}}
    <g fill="#fff" fill-opacity=".14">
        <path d="M-10 118a34 34 0 0 1 34-34c4 0 8 1 12 2a42 42 0 0 1 80 10 28 28 0 0 1 4 56H-10z" /><rect x="-120" y="108" width="112" height="32" />
        <path d="M232 70a30 30 0 0 1 26-30 36 36 0 0 1 68 8 26 26 0 0 1 40 22 24 24 0 0 1-8 46H246a28 28 0 0 1-14-46z" /><rect x="350" y="80" width="120" height="36" />
    </g>
    {{-- garis lengkung --}}
    <path d="M-10 214 Q180 262 370 200" fill="none" stroke="#fff" stroke-opacity=".28" stroke-width="1.5" />
    {{-- kilau --}}
    <g fill="#fff">
        <path class="ic-twinkle" style="--d:0s" d="M60 60l3 9 9 3-9 3-3 9-3-9-9-3 9-3z" />
        <path class="ic-twinkle" style="--d:.9s" d="M300 150l2.5 7 7 2.5-7 2.5-2.5 7-2.5-7-7-2.5 7-2.5z" />
        <path class="ic-twinkle" style="--d:1.6s" d="M40 190l2 5.5 5.5 2-5.5 2-2 5.5-2-5.5-5.5-2 5.5-2z" />
        <path class="ic-twinkle" style="--d:.5s" d="M170 36l2 5.5 5.5 2-5.5 2-2 5.5-2-5.5-5.5-2 5.5-2z" />
    </g>

    <g class="ic-art-in">
        {{-- bayangan --}}
        <ellipse cx="170" cy="258" rx="82" ry="9" fill="#0b4a85" fill-opacity=".35" />

        <g class="ic-float">
            {{-- pegangan --}}
            <path d="M156 96v-8a14 14 0 0 1 28 0v8" fill="none" stroke="#0b4a85" stroke-width="7" stroke-linecap="round" />
            {{-- kantong samping (botol) --}}
            <rect x="104" y="172" width="22" height="64" rx="11" fill="#c9d6e6" />
            {{-- badan ransel --}}
            <rect x="116" y="92" width="108" height="158" rx="38" fill="#fff" />
            {{-- penutup atas, tepi bawah melengkung --}}
            <path d="M116 126a38 38 0 0 1 38-34h32a38 38 0 0 1 38 34v10q-54 28-108 0z" fill="#e4effb" />
            <path d="M116 136q54 28 108 0" fill="none" stroke="#c9d6e6" stroke-width="3" />
            {{-- tali dan gesper --}}
            <rect x="165" y="146" width="10" height="34" rx="3" fill="#0b4a85" />
            <rect x="160" y="172" width="20" height="13" rx="3.5" fill="#106ebe" />
            {{-- kantong depan --}}
            <rect x="134" y="192" width="72" height="46" rx="12" fill="#e4effb" />
            {{-- stiker RFID --}}
            <rect x="156" y="198" width="28" height="28" rx="8" fill="#106ebe" />
            <g fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round">
                <path d="M165 207.5a7.5 7.5 0 0 1 0 9" /><path d="M170 205a11 11 0 0 1 0 14" /><path d="M175 202.5a14.5 14.5 0 0 1 0 19" />
            </g>
        </g>

        {{-- kartu daftar bawaan --}}
        <g>
            <rect x="214" y="112" width="124" height="104" rx="10" fill="#fff" />
            <rect x="214" y="112" width="124" height="104" rx="10" fill="none" stroke="#0b4a85" stroke-opacity=".12" />
            <rect x="228" y="124" width="44" height="7" rx="3.5" fill="#0a1d33" />
            <g>
                <circle cx="234" cy="148" r="6.5" fill="#106ebe" />
                <path class="ic-art-tick" style="--d:1.1s" d="M231 148l2.4 2.4 4-4.6" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="246" y="145" width="58" height="6" rx="3" fill="#c9d6e6" />
            </g>
            <g>
                <circle cx="234" cy="168" r="6.5" fill="#106ebe" />
                <path class="ic-art-tick" style="--d:1.6s" d="M231 168l2.4 2.4 4-4.6" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="246" y="165" width="44" height="6" rx="3" fill="#c9d6e6" />
            </g>
            <g>
                <circle cx="234" cy="188" r="6.5" fill="#106ebe" />
                <path class="ic-art-tick" style="--d:2.1s" d="M231 188l2.4 2.4 4-4.6" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="246" y="185" width="52" height="6" rx="3" fill="#c9d6e6" />
            </g>
            <g>
                <circle cx="234" cy="206" r="5.5" fill="none" stroke="#d97706" stroke-width="2" />
                <rect x="246" y="203" width="32" height="6" rx="3" fill="#f3d9b1" />
            </g>
        </g>
    </g>
</svg>