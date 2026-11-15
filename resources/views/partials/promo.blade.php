{{-- Promo --}}
@php
    $showPromo1 = \App\Services\PosterService::isVisible('promo_1');
    $showPromo2 = \App\Services\PosterService::isVisible('promo_2');
@endphp

@if($showPromo1 || $showPromo2)
<section id="promo" class="scroll-mt-20 max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-14">
    @if($showPromo1)
        <div class="w-full overflow-hidden rounded-2xl shadow-sm">
            <img src="{{ \App\Services\PosterService::get('promo_1') }}" alt="Promo 1" class="w-full h-auto block">
        </div>
    @endif

    @if($showPromo2)
        <div class="w-full overflow-hidden rounded-2xl shadow-sm {{ $showPromo1 ? 'mt-6 sm:mt-8' : '' }}">
            <img src="{{ \App\Services\PosterService::get('promo_2') }}" alt="Promo 2" class="w-full h-auto block">
        </div>
    @endif
</section>
@endif
