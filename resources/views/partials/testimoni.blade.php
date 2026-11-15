{{-- Testimoni --}}
@php
    $testimonials = \App\Services\TestimonialService::getVisible();
@endphp

@if(count($testimonials) > 0)
<section id="testimoni" class="scroll-mt-20 py-14 sm:py-20 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="mb-8">
            <p class="text-brand-700 font-semibold tracking-wide uppercase text-xs">Testimoni</p>
            <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">Kata Mereka Tentang Kami</h2>
            <p class="mt-2 text-slate-600">Cerita singkat dari pelanggan yang sudah merasakan layanan kami.</p>
        </div>

        <div class="space-y-4">
            @foreach($testimonials as $t)
            <article class="bg-[#0f2c66] text-white rounded-2xl p-6 shadow-card">
                <div class="flex items-start gap-4">
                    <img class="w-12 h-12 rounded-full object-cover ring-2 ring-emerald-400 shrink-0" src="{{ $t['img'] }}" alt="{{ $t['name'] }}" />
                    <div class="flex-1">
                        <p class="text-xs italic text-white/90 leading-relaxed">{{ $t['text'] }}</p>
                        <div class="mt-3">
                            <p class="font-semibold">{{ $t['name'] }}</p>
                            <p class="text-xs text-white/70">{{ $t['role'] }}</p>
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">
            <a href="https://wa.me/6283176405868?text=Halo%2C%20saya%20siap%20berlangganan%20XLHOME.%20Mohon%20dipandu%20dari%20cek%20area%20hingga%20instalasi."
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center w-full sm:w-auto bg-brand-700 hover:bg-brand-800 text-white font-semibold px-6 py-3 rounded-xl shadow-card">
                Daftar Sekarang via WhatsApp
            </a>
        </div>
    </div>
</section>
@endif
