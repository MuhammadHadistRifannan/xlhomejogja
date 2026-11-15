{{-- Hero Section --}}
@php
    $heroCoverageBtnClasses = \App\Services\PosterService::coverageButtonClasses();
@endphp
<section id="hero" class="bg-brand-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <h1 class="text-white text-3xl sm:text-4xl font-extrabold leading-tight max-w-3xl">
            XLHOME Solusi Provider Internet <br class="hidden sm:block"> Rumah &amp; Hiburan
        </h1>
        <p class="mt-2 text-white/80 font-extrabold text-2xl sm:text-3xl">#JadiLebihTerkoneksi</p>

        <div class="mt-8 flex items-center gap-4 flex-wrap">
            <a href="#coverage-checker"
               class="inline-flex items-center gap-2 bg-white text-brand-900 font-semibold shadow hover:shadow-lg transition {{ $heroCoverageBtnClasses['hero_btn'] }}">
                Cek Area
            </a>
            <a href="#promo" class="text-white underline underline-offset-4">Lihat Promo Pelanggan →</a>
        </div>

        <img src="https://i.imghippo.com/files/rot3442HQ.png" alt="XLHOME Hero" class="mt-8 max-w-full max-h-[380px] sm:max-h-[440px] object-contain mx-auto block">
    </div>
</section>

@if(\App\Services\PosterService::isVisible('hero_banner'))
    <section class="max-w-5xl mx-auto px-4 sm:px-6 my-8 sm:my-12">
        <div class="w-full overflow-hidden rounded-2xl sm:rounded-3xl shadow-lg border border-slate-100 bg-white hover:shadow-xl transition-shadow duration-300">
            <img src="{{ \App\Services\PosterService::get('hero_banner') }}"
                 alt="Banner Promo XLHOME"
                 class="w-full max-h-[380px] sm:max-h-[440px] object-cover sm:object-contain mx-auto block">
        </div>
    </section>
@endif
