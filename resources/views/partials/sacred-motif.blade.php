@php
    $motif = $symbol ?? 'om-mandala';
    $svgClass = $class ?? '';
@endphp

@switch($motif)
    @case('om-mandala')
        <svg viewBox="0 0 120 120" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="60" cy="60" r="56" stroke="currentColor" stroke-opacity="0.28" stroke-width="1.5" stroke-dasharray="3 4"/>
            <circle cx="60" cy="60" r="47" stroke="var(--brand-secondary)" stroke-opacity="0.55" stroke-width="1.25"/>
            {{-- 8-petal lotus geometry --}}
            @for($i = 0; $i < 8; $i++)
                <g transform="rotate({{ $i * 45 }} 60 60)">
                    <path d="M60 8C64 17 66 24 60 30C54 24 56 17 60 8Z" fill="var(--brand-secondary)" fill-opacity="0.26" stroke="var(--brand-secondary)" stroke-opacity="0.72" stroke-width="1"/>
                </g>
            @endfor
            {{-- Sri Chakra interlocking triangles --}}
            <polygon points="60,26 89,76 31,76" stroke="currentColor" stroke-opacity="0.4" stroke-width="1.2" fill="none"/>
            <polygon points="60,94 89,44 31,44" stroke="var(--brand-secondary)" stroke-opacity="0.45" stroke-width="1.2" fill="none"/>
            <circle cx="60" cy="60" r="26" fill="var(--brand-primary)" fill-opacity="0.16" stroke="var(--brand-secondary)" stroke-width="1.5"/>
            <text x="60" y="70" text-anchor="middle" font-size="31" font-weight="700" fill="currentColor" style="font-family: 'Noto Sans Devanagari', 'Nirmala UI', serif;">ॐ</text>
        </svg>
        @break

    @case('padma')
        <svg viewBox="0 0 80 80" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Outer & inner lotus petals --}}
            <path d="M40 12C45 24 47 37 40 50C33 37 35 24 40 12Z" fill="var(--brand-secondary)" fill-opacity="0.32" stroke="var(--brand-primary)" stroke-width="2" stroke-linejoin="round"/>
            <path d="M40 50C28 42 21 30 22 18C32 23 38 35 40 50Z" fill="var(--brand-secondary)" fill-opacity="0.22" stroke="var(--brand-primary)" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M40 50C52 42 59 30 58 18C48 23 42 35 40 50Z" fill="var(--brand-secondary)" fill-opacity="0.22" stroke="var(--brand-primary)" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M40 52C24 50 12 41 10 29C22 30 33 39 40 52Z" fill="var(--brand-primary)" fill-opacity="0.14" stroke="var(--brand-secondary)" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M40 52C56 50 68 41 70 29C58 30 47 39 40 52Z" fill="var(--brand-primary)" fill-opacity="0.14" stroke="var(--brand-secondary)" stroke-width="1.8" stroke-linejoin="round"/>
            {{-- Base & sacred water ripples --}}
            <path d="M20 57C28 53 52 53 60 57" stroke="var(--brand-secondary)" stroke-width="2" stroke-linecap="round"/>
            <path d="M14 63C24 66 56 66 66 63" stroke="var(--brand-primary)" stroke-opacity="0.65" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M24 69C32 71 48 71 56 69" stroke="var(--brand-secondary)" stroke-opacity="0.7" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('kalash')
        <svg viewBox="0 0 80 80" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Mango Leaves Fan --}}
            <path d="M40 28C33 19 25 14 16 17C20 25 29 29 40 28Z" fill="#15803d" fill-opacity="0.82" stroke="#166534" stroke-width="1.4"/>
            <path d="M40 28C47 19 55 14 64 17C60 25 51 29 40 28Z" fill="#15803d" fill-opacity="0.82" stroke="#166534" stroke-width="1.4"/>
            <path d="M40 27C35 16 32 10 27 8C26 16 31 23 40 27Z" fill="#16a34a" fill-opacity="0.85" stroke="#166534" stroke-width="1.3"/>
            <path d="M40 27C45 16 48 10 53 8C54 16 49 23 40 27Z" fill="#16a34a" fill-opacity="0.85" stroke="#166534" stroke-width="1.3"/>
            {{-- Sacred Coconut (Shriphal) --}}
            <ellipse cx="40" cy="23" rx="9" ry="10.5" fill="#92400e" stroke="#78350f" stroke-width="1.5"/>
            <path d="M35 19C38 20 42 20 45 19" stroke="#fde68a" stroke-opacity="0.55" stroke-width="1.3" stroke-linecap="round"/>
            {{-- Kalash Neck Rim --}}
            <path d="M29 31H51L48 36H32L29 31Z" fill="var(--brand-secondary)" stroke="var(--brand-primary)" stroke-width="1.6" stroke-linejoin="round"/>
            {{-- Kalash Pot Body --}}
            <path d="M32 36C21 41 18 55 24 64C28 69 52 69 56 64C62 55 59 41 48 36H32Z" fill="var(--brand-secondary)" fill-opacity="0.28" stroke="var(--brand-primary)" stroke-width="2" stroke-linejoin="round"/>
            {{-- Sacred Band & Bindu on Kalash --}}
            <path d="M22.5 47C30 50 50 50 57.5 47" stroke="var(--brand-primary)" stroke-width="1.8"/>
            <path d="M40 43V61M33 52H47" stroke="var(--brand-primary)" stroke-width="2" stroke-linecap="round"/>
            <circle cx="40" cy="52" r="2.2" fill="var(--brand-secondary)"/>
            {{-- Base Stand --}}
            <path d="M27 68H53" stroke="var(--brand-primary)" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
        @break

    @case('swastika')
        <svg viewBox="0 0 80 80" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="40" cy="40" r="32" fill="var(--brand-secondary)" fill-opacity="0.12" stroke="var(--brand-secondary)" stroke-width="1.6" stroke-dasharray="4 3"/>
            <circle cx="40" cy="40" r="26" stroke="var(--brand-primary)" stroke-opacity="0.35" stroke-width="1.2"/>
            {{-- Auspicious Right-Facing Vedic Swastik --}}
            <path d="M40 20V60M20 40H60" stroke="var(--brand-primary)" stroke-width="4" stroke-linecap="round"/>
            <path d="M40 20H54M60 40V54M40 60H26M20 40V26" stroke="var(--brand-primary)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            {{-- 4 Sacred Bindus --}}
            <circle cx="48" cy="31" r="2.5" fill="var(--brand-secondary)"/>
            <circle cx="49" cy="48" r="2.5" fill="var(--brand-secondary)"/>
            <circle cx="32" cy="49" r="2.5" fill="var(--brand-secondary)"/>
            <circle cx="31" cy="32" r="2.5" fill="var(--brand-secondary)"/>
        </svg>
        @break

    @case('shankha')
        <svg viewBox="0 0 80 80" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Sacred Conch Shell --}}
            <path d="M22 57C16 48 18 32 30 22C39 15 51 15 58 22C65 29 63 42 54 51C46 59 32 63 22 57Z" fill="var(--brand-secondary)" fill-opacity="0.18" stroke="var(--brand-primary)" stroke-width="2" stroke-linejoin="round"/>
            <path d="M22 57L14 65L26 60" fill="var(--brand-secondary)" fill-opacity="0.3" stroke="var(--brand-primary)" stroke-width="1.8" stroke-linejoin="round"/>
            {{-- Spiral Interior Ridges --}}
            <path d="M35 28C41 25 48 27 51 33C54 39 50 47 43 49C37 51 31 47 31 41C31 36 35 33 39 34C42 35 43 38 41 41" stroke="var(--brand-primary)" stroke-width="2" stroke-linecap="round"/>
            <path d="M26 35C30 30 36 25 43 22" stroke="var(--brand-secondary)" stroke-width="1.6" stroke-linecap="round"/>
            {{-- Auspicious Sound Waves --}}
            <path d="M62 18C66 22 67 27 65 32" stroke="var(--brand-secondary)" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M66 13C72 19 73 28 70 36" stroke="var(--brand-secondary)" stroke-opacity="0.65" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('diya')
        <svg viewBox="0 0 80 80" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Flame Halo --}}
            <circle cx="40" cy="28" r="17" fill="var(--brand-secondary)" fill-opacity="0.18"/>
            {{-- Outer Flame --}}
            <path d="M40 11C45 19 50 26 48 34C46.5 39 43.5 41 40 41C36.5 41 33.5 39 32 34C30 26 35 19 40 11Z" fill="var(--brand-secondary)" stroke="#d97706" stroke-width="1.4"/>
            {{-- Inner Flame Core --}}
            <path d="M40 20C42.5 25 44.5 29 43.5 34C42.8 36.8 41.5 38 40 38C38.5 38 37.2 36.8 36.5 34C35.5 29 37.5 25 40 20Z" fill="#fef3c7"/>
            {{-- Earthen Diya Bowl --}}
            <path d="M14 45C20 43 30 47 40 47C50 47 60 43 66 45C62 57 52 64 40 64C28 64 18 57 14 45Z" fill="var(--brand-primary)" fill-opacity="0.9" stroke="var(--brand-primary)" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M23 52C30 55 50 55 57 52" stroke="var(--brand-secondary)" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M30 64H50" stroke="var(--brand-secondary)" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        @break

    @case('trishul')
        <svg viewBox="0 0 80 80" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Central Spike & Shaft --}}
            <path d="M40 10L44 21L40 24L36 21L40 10Z" fill="var(--brand-secondary)" stroke="var(--brand-primary)" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M40 23V69" stroke="var(--brand-primary)" stroke-width="3" stroke-linecap="round"/>
            {{-- Outer Curved Prongs --}}
            <path d="M21 20C20 33 27 41 40 41C53 41 60 33 59 20" stroke="var(--brand-primary)" stroke-width="2.8" stroke-linecap="round"/>
            <path d="M21 15L25 22L21 24L18 21L21 15Z" fill="var(--brand-secondary)" stroke="var(--brand-primary)" stroke-width="1.3"/>
            <path d="M59 15L62 21L59 24L55 22L59 15Z" fill="var(--brand-secondary)" stroke="var(--brand-primary)" stroke-width="1.3"/>
            {{-- Damaru Drum --}}
            <path d="M31 46L49 54L31 54L49 46Z" fill="var(--brand-secondary)" fill-opacity="0.7" stroke="var(--brand-primary)" stroke-width="1.5" stroke-linejoin="round"/>
            {{-- Tripundra Tilak Accents --}}
            <circle cx="40" cy="34" r="2.2" fill="var(--brand-secondary)"/>
        </svg>
        @break

    @case('chakra')
        <svg viewBox="0 0 80 80" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="40" cy="40" r="26" fill="var(--brand-secondary)" fill-opacity="0.14" stroke="var(--brand-primary)" stroke-width="2.4"/>
            <circle cx="40" cy="40" r="20" stroke="var(--brand-secondary)" stroke-width="1.4"/>
            <circle cx="40" cy="40" r="6" fill="var(--brand-secondary)" stroke="var(--brand-primary)" stroke-width="1.8"/>
            @for($i = 0; $i < 8; $i++)
                <g transform="rotate({{ $i * 45 }} 40 40)">
                    <line x1="40" y1="20" x2="40" y2="34" stroke="var(--brand-primary)" stroke-width="2" stroke-linecap="round"/>
                    <path d="M40 8L43 14H37L40 8Z" fill="var(--brand-secondary)"/>
                </g>
            @endfor
        </svg>
        @break

    @case('toran')
        <svg viewBox="0 0 1200 44" preserveAspectRatio="xMidYMin slice" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            @for($x = 0; $x < 1200; $x += 100)
                <path d="M{{ $x }} 0Q{{ $x + 50 }} 34 {{ $x + 100 }} 0" stroke="var(--brand-secondary)" stroke-opacity="0.72" stroke-width="2.2" fill="none"/>
                {{-- Mango leaves cluster --}}
                <path d="M{{ $x + 25 }} 12C{{ $x + 20 }} 22 {{ $x + 22 }} 29 {{ $x + 26 }} 32C{{ $x + 30 }} 28 {{ $x + 31 }} 21 {{ $x + 25 }} 12Z" fill="#16a34a" fill-opacity="0.72"/>
                <path d="M{{ $x + 75 }} 12C{{ $x + 70 }} 22 {{ $x + 72 }} 29 {{ $x + 76 }} 32C{{ $x + 80 }} 28 {{ $x + 81 }} 21 {{ $x + 75 }} 12Z" fill="#16a34a" fill-opacity="0.72"/>
                {{-- Marigold blossom & hanging bell --}}
                <circle cx="{{ $x + 50 }}" cy="17" r="6" fill="var(--brand-secondary)"/>
                <circle cx="{{ $x + 50 }}" cy="17" r="2.6" fill="#fef3c7"/>
                <path d="M{{ $x + 50 }} 23V28" stroke="#fde68a" stroke-width="1.3"/>
                <path d="M{{ $x + 46 }} 35C{{ $x + 46 }} 30 {{ $x + 54 }} 30 {{ $x + 54 }} 35H{{ $x + 46 }}Z" fill="#fde68a" fill-opacity="0.9"/>
            @endfor
        </svg>
        @break

    @case('temple-shikhar')
        <svg viewBox="0 0 240 130" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Kalash Spire --}}
            <line x1="120" y1="6" x2="120" y2="26" stroke="var(--brand-secondary)" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M120 8L134 13L120 18Z" fill="var(--brand-secondary)"/>
            <circle cx="120" cy="24" r="4" fill="var(--brand-secondary)"/>
            {{-- Tiered Temple Shikhara --}}
            <path d="M104 34H136L146 52H94L104 34Z" fill="currentColor" fill-opacity="0.08" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
            <path d="M88 52H152L164 74H76L88 52Z" fill="currentColor" fill-opacity="0.08" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
            <path d="M68 74H172L186 98H54L68 74Z" fill="currentColor" fill-opacity="0.08" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
            {{-- Side Mini Shikhars --}}
            <path d="M36 98L52 66L68 98H36Z" fill="currentColor" fill-opacity="0.06" stroke="currentColor" stroke-opacity="0.3" stroke-width="1.3"/>
            <path d="M172 98L188 66L204 98H172Z" fill="currentColor" fill-opacity="0.06" stroke="currentColor" stroke-opacity="0.3" stroke-width="1.3"/>
            {{-- Sanctum Arch --}}
            <path d="M102 122V94C102 83 138 83 138 94V122" stroke="var(--brand-secondary)" stroke-width="2" fill="var(--brand-secondary)" fill-opacity="0.1"/>
            <line x1="20" y1="122" x2="220" y2="122" stroke="currentColor" stroke-opacity="0.3" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('sudarshan-chakra')
        <svg viewBox="0 0 200 200" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Outer serrated celestial flame blades (16 curved Sudarshan teeth) --}}
            @for($i = 0; $i < 16; $i++)
                <g transform="rotate({{ $i * 22.5 }} 100 100)">
                    <path d="M100 6C106 16 109 24 103 33C97 26 95 18 100 6Z" fill="currentColor" fill-opacity="0.85"/>
                </g>
            @endfor
            {{-- Concentric sacred rings --}}
            <circle cx="100" cy="100" r="69" stroke="currentColor" stroke-width="6"/>
            <circle cx="100" cy="100" r="59" stroke="currentColor" stroke-width="2" stroke-dasharray="5 4"/>
            {{-- 12-petal inner lotus rays --}}
            @for($i = 0; $i < 12; $i++)
                <g transform="rotate({{ $i * 30 }} 100 100)">
                    <path d="M100 41C105 55 105 70 100 81C95 70 95 55 100 41Z" fill="currentColor" fill-opacity="0.7"/>
                </g>
            @endfor
            <circle cx="100" cy="100" r="21" stroke="currentColor" stroke-width="4" fill="currentColor" fill-opacity="0.22"/>
            <circle cx="100" cy="100" r="8" fill="currentColor"/>
        </svg>
        @break

    @case('gada')
        <svg viewBox="0 0 140 260" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Crown Spire & Kalash Tip --}}
            <path d="M70 10L78 30H62L70 10Z" fill="currentColor"/>
            <ellipse cx="70" cy="34" rx="14" ry="5" fill="currentColor"/>
            {{-- Fluted Kaumodaki Globular Head --}}
            <path d="M70 39C40 42 26 66 30 92C33 114 48 128 60 133H80C92 128 107 114 110 92C114 66 100 42 70 39Z" fill="currentColor" fill-opacity="0.88"/>
            {{-- Carved Vertical Flutes (highlights carved via subtle translucent strokes) --}}
            <path d="M70 40V132" stroke="#ffffff" stroke-opacity="0.35" stroke-width="2.2"/>
            <path d="M55 43C44 68 45 104 58 131" stroke="#ffffff" stroke-opacity="0.3" stroke-width="2" fill="none"/>
            <path d="M85 43C96 68 95 104 82 131" stroke="#ffffff" stroke-opacity="0.3" stroke-width="2" fill="none"/>
            <path d="M31 84C48 92 92 92 109 84" stroke="#ffffff" stroke-opacity="0.35" stroke-width="2.2" fill="none"/>
            {{-- Ornamental Collar Rings --}}
            <rect x="54" y="133" width="32" height="8" rx="4" fill="currentColor"/>
            <rect x="58" y="143" width="24" height="6" rx="3" fill="currentColor" fill-opacity="0.85"/>
            {{-- Tapered Shaft --}}
            <path d="M62 149H78L75 232H65L62 149Z" fill="currentColor" fill-opacity="0.92"/>
            <line x1="63" y1="172" x2="77" y2="172" stroke="#ffffff" stroke-opacity="0.35" stroke-width="2"/>
            <line x1="64" y1="196" x2="76" y2="196" stroke="#ffffff" stroke-opacity="0.35" stroke-width="2"/>
            <line x1="64" y1="216" x2="76" y2="216" stroke="#ffffff" stroke-opacity="0.35" stroke-width="2"/>
            {{-- Pommel Base --}}
            <circle cx="70" cy="240" r="10" fill="currentColor"/>
            <path d="M70 250L75 258H65L70 250Z" fill="currentColor"/>
        </svg>
        @break

    @case('rath-chakra')
        <svg viewBox="0 0 220 220" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Heavy Carved Temple Chariot Rim --}}
            <circle cx="110" cy="110" r="98" stroke="currentColor" stroke-width="8"/>
            <circle cx="110" cy="110" r="85" stroke="currentColor" stroke-width="3.5"/>
            {{-- Outer Rim Floral Medallions & 16 Chariot Spokes --}}
            @for($i = 0; $i < 16; $i++)
                <g transform="rotate({{ $i * 22.5 }} 110 110)">
                    <circle cx="110" cy="18.5" r="3.5" fill="currentColor"/>
                    <path d="M107 25H113L111.5 80H108.5L107 25Z" fill="currentColor" fill-opacity="0.9"/>
                    <circle cx="110" cy="54" r="4.5" fill="currentColor"/>
                </g>
            @endfor
            {{-- Inner Scalloped Hub (Konark / Jagannath Wheel Hub) --}}
            <circle cx="110" cy="110" r="30" stroke="currentColor" stroke-width="5" fill="currentColor" fill-opacity="0.18"/>
            <circle cx="110" cy="110" r="18" stroke="currentColor" stroke-width="3" stroke-dasharray="4 3"/>
            <circle cx="110" cy="110" r="9" fill="currentColor"/>
        </svg>
        @break

    @case('bansuri')
        <svg viewBox="0 0 240 120" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Peacock Feather (Mayurpankhi) Crown --}}
            <g transform="rotate(-14 68 48)">
                <path d="M62 72C46 50 42 26 56 14C70 2 90 12 92 34C94 54 78 68 62 72Z" fill="currentColor" fill-opacity="0.35" stroke="currentColor" stroke-width="2.5"/>
                <ellipse cx="69" cy="36" rx="11" ry="15" fill="currentColor" fill-opacity="0.65"/>
                <ellipse cx="70" cy="34" rx="5.5" ry="7.5" fill="currentColor"/>
                <path d="M62 72C65 82 66 89 65 96" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
            </g>
            {{-- Sacred Bamboo Bansuri Flute --}}
            <g transform="rotate(-8 125 76)">
                <rect x="24" y="68" width="196" height="14" rx="7" fill="currentColor" fill-opacity="0.9"/>
                {{-- Embouchure & 6 Finger Holes --}}
                <circle cx="52" cy="75" r="3" fill="#ffffff" fill-opacity="0.55"/>
                <circle cx="106" cy="75" r="2.7" fill="#ffffff" fill-opacity="0.55"/>
                <circle cx="122" cy="75" r="2.7" fill="#ffffff" fill-opacity="0.55"/>
                <circle cx="138" cy="75" r="2.7" fill="#ffffff" fill-opacity="0.55"/>
                <circle cx="158" cy="75" r="2.7" fill="#ffffff" fill-opacity="0.55"/>
                <circle cx="174" cy="75" r="2.7" fill="#ffffff" fill-opacity="0.55"/>
                <circle cx="190" cy="75" r="2.7" fill="#ffffff" fill-opacity="0.55"/>
                {{-- Decorative Silk Bands --}}
                <rect x="74" y="66" width="6" height="18" rx="2" fill="currentColor"/>
                <rect x="206" y="66" width="6" height="18" rx="2" fill="currentColor"/>
            </g>
        </svg>
        @break

    @case('bakul-flower')
        <svg viewBox="0 0 60 60" class="{{ $svgClass }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Outer 10 pointed star florets characteristic of Bakul (Mimusops elengi) --}}
            @for($i = 0; $i < 10; $i++)
                <g transform="rotate({{ $i * 36 }} 30 30)">
                    <path d="M30 4C32.2 13 33.4 20 30 26C26.6 20 27.8 13 30 4Z" fill="#fffaf0" stroke="var(--brand-secondary)" stroke-opacity="0.72" stroke-width="1"/>
                </g>
            @endfor
            {{-- Inner staggered star petals --}}
            @for($i = 0; $i < 10; $i++)
                <g transform="rotate({{ ($i * 36) + 18 }} 30 30)">
                    <path d="M30 10C31.6 16.5 32.3 21.5 30 26C27.7 21.5 28.4 16.5 30 10Z" fill="#fef3c7" fill-opacity="0.92" stroke="var(--brand-primary)" stroke-opacity="0.32" stroke-width="0.8"/>
                </g>
            @endfor
            {{-- Warm saffron/maroon center stamen ring --}}
            <circle cx="30" cy="30" r="4.8" fill="var(--brand-secondary)" fill-opacity="0.88" stroke="var(--brand-primary)" stroke-opacity="0.45" stroke-width="1"/>
            <circle cx="30" cy="30" r="2.1" fill="#ffffff" fill-opacity="0.85"/>
        </svg>
        @break
@endswitch
