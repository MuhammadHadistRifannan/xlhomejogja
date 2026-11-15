{{-- Footer --}}
<footer class="relative overflow-hidden bg-gradient-to-b from-[#04133b] to-[#020817] pt-16 pb-10 border-t border-white/10">
    <div class="absolute top-0 left-0 w-72 h-72 bg-cyan-400/10 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 bg-blue-500/10 blur-3xl rounded-full"></div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <div>
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-xl border border-white/10 flex items-center justify-center">📡</div>
                    <div>
                        <h3 class="text-2xl font-extrabold text-white">XLHOME</h3>
                        <p class="text-cyan-300 text-sm">Internet Rumah Modern</p>
                    </div>
                </div>
                <p class="text-slate-300 leading-relaxed max-w-md">Solusi internet rumah cepat, stabil dan modern untuk keluarga Indonesia.</p>
            </div>

            <div class="flex md:justify-end">
                <div class="flex items-center gap-5">
                    @foreach(\App\Services\SocialService::getVisible() as $social)
                        <a href="{{ $social['url'] }}"
                           target="{{ str_starts_with($social['url'], 'mailto:') ? '_self' : '_blank' }}"
                           rel="noopener noreferrer"
                           class="social-icon"
                           title="{{ $social['label'] }}">
                            {!! \App\Services\SocialService::svg($social['key']) !!}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-14 pt-6 border-t border-white/10 text-center">
            <p class="text-slate-400 text-sm">
                &copy; {{ date('Y') }} XLHOME Promo — All Rights Reserved &bull; 
                <a href="{{ route('admin.login') }}" class="hover:text-cyan-400 transition ml-1 opacity-70 hover:opacity-100">Panel CMS</a>
            </p>
        </div>
    </div>
</footer>
