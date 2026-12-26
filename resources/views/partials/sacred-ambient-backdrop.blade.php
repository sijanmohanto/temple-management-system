@push('styles')
    @include('partials.sacred-ambient-backdrop-styles')
@endpush

<!-- Animated Sacred Background Shadows (Sudarshan Chakra, Gada, Rath er Chaka, Bansuri) + Falling Bakul Flowers -->
<div class="sacred-ambient-backdrop" aria-hidden="true">
    <div class="bg-shadow-motif bg-shadow-sudarshan">
        @include('partials.sacred-motif', ['symbol' => 'sudarshan-chakra', 'class' => 'w-100 h-100'])
    </div>
    <div class="bg-shadow-motif bg-shadow-bansuri">
        @include('partials.sacred-motif', ['symbol' => 'bansuri', 'class' => 'w-100 h-100'])
    </div>
    <div class="bg-shadow-motif bg-shadow-rath-wheel">
        @include('partials.sacred-motif', ['symbol' => 'rath-chakra', 'class' => 'w-100 h-100'])
    </div>
    <div class="bg-shadow-motif bg-shadow-chakra-mid">
        @include('partials.sacred-motif', ['symbol' => 'sudarshan-chakra', 'class' => 'w-100 h-100'])
    </div>
    <div class="bg-shadow-motif bg-shadow-gada">
        @include('partials.sacred-motif', ['symbol' => 'gada', 'class' => 'w-100 h-100'])
    </div>
    <div class="bg-shadow-motif bg-shadow-rath-lower">
        @include('partials.sacred-motif', ['symbol' => 'rath-chakra', 'class' => 'w-100 h-100'])
    </div>

    @php
        $bokulShower = [
            ['left' => '4%',  'size' => 22, 'dur' => '16s', 'delay' => '-3s',  'anim' => 'bokulFallRight'],
            ['left' => '11%', 'size' => 18, 'dur' => '19s', 'delay' => '-11s', 'anim' => 'bokulFallLeft'],
            ['left' => '18%', 'size' => 25, 'dur' => '15s', 'delay' => '-6s',  'anim' => 'bokulFallRight'],
            ['left' => '26%', 'size' => 20, 'dur' => '21s', 'delay' => '-14s', 'anim' => 'bokulFallLeft'],
            ['left' => '34%', 'size' => 24, 'dur' => '17s', 'delay' => '-2s',  'anim' => 'bokulFallRight'],
            ['left' => '43%', 'size' => 17, 'dur' => '22s', 'delay' => '-9s',  'anim' => 'bokulFallLeft'],
            ['left' => '52%', 'size' => 26, 'dur' => '16s', 'delay' => '-13s', 'anim' => 'bokulFallRight'],
            ['left' => '61%', 'size' => 19, 'dur' => '20s', 'delay' => '-5s',  'anim' => 'bokulFallLeft'],
            ['left' => '69%', 'size' => 23, 'dur' => '14s', 'delay' => '-10s', 'anim' => 'bokulFallRight'],
            ['left' => '77%', 'size' => 21, 'dur' => '18s', 'delay' => '-1s',  'anim' => 'bokulFallLeft'],
            ['left' => '84%', 'size' => 27, 'dur' => '16s', 'delay' => '-8s',  'anim' => 'bokulFallRight'],
            ['left' => '91%', 'size' => 18, 'dur' => '21s', 'delay' => '-16s', 'anim' => 'bokulFallLeft'],
            ['left' => '96%', 'size' => 22, 'dur' => '15s', 'delay' => '-4s',  'anim' => 'bokulFallLeft'],
            ['left' => '8%',  'size' => 24, 'dur' => '23s', 'delay' => '-18s', 'anim' => 'bokulFallRight'],
        ];
    @endphp
    @foreach($bokulShower as $floret)
        <div class="bokul-blossom"
             style="left: {{ $floret['left'] }}; width: {{ $floret['size'] }}px; height: {{ $floret['size'] }}px; animation: {{ $floret['anim'] }} {{ $floret['dur'] }} linear {{ $floret['delay'] }} infinite;">
            @include('partials.sacred-motif', ['symbol' => 'bakul-flower', 'class' => 'w-100 h-100'])
        </div>
    @endforeach
</div>
