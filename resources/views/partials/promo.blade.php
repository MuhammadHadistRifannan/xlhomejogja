{{-- Promo --}}
@php
    $showPromo1 = \App\Services\PosterService::isVisible('promo_1');
    $showPromo2 = \App\Services\PosterService::isVisible('promo_2');
@endphp

@if($showPromo1 || $showPromo2)
<section id="promo" class="scroll-mt-20 max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-16">
    <div class="space-y-8 sm:space-y-12">
        @if($showPromo1)
            <div class="w-full overflow-hidden rounded-2xl sm:rounded-3xl shadow-lg border border-slate-100 bg-white hover:shadow-xl transition-shadow duration-300">
                <img src="{{ \App\Services\PosterService::get('promo_1') }}"
                     alt="Promo XLHOME 1"
                     class="w-full max-h-[380px] sm:max-h-[440px] object-cover sm:object-contain mx-auto block">
            </div>
        @endif

        @if($showPromo2)
            <div class="w-full overflow-hidden rounded-2xl sm:rounded-3xl shadow-lg border border-slate-100 bg-white hover:shadow-xl transition-shadow duration-300">
                <img src="{{ \App\Services\PosterService::get('promo_2') }}"
                     alt="Promo XLHOME 2"
                     class="w-full max-h-[380px] sm:max-h-[440px] object-cover sm:object-contain mx-auto block">
            </div>
        @endif
    </div>
</section>
@endif
