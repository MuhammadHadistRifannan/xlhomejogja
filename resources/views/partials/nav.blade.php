{{-- Sticky Fixed Navigation --}}
<header id="mainHeader" class="fixed top-0 left-0 right-0 w-full z-50 bg-white border-b border-slate-100 shadow-xs transition-shadow duration-300" style="left: 0; right: 0; width: 100%; background-color: #ffffff !important;">
    <div class="w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        @php
            $logoUrl = \App\Services\PosterService::get('site_logo');
            if ($logoUrl && str_starts_with($logoUrl, '/uploads/')) {
                $cleanPath = explode('?', $logoUrl)[0];
                $fullPath = public_path(ltrim($cleanPath, '/'));
                if (file_exists($fullPath)) {
                    $logoUrl = $cleanPath . '?v=' . filemtime($fullPath);
                }
            }
        @endphp

        {{-- Logo Brand --}}
        <a href="#hero" class="flex items-center gap-3 shrink-0 focus:outline-none focus:ring-2 focus:ring-brand-500 rounded-lg" aria-label="XLHOME Beranda">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo XLHOME" class="h-9 sm:h-10 w-auto object-contain max-w-[150px] sm:max-w-[180px]">
            @else
                <div class="flex items-center gap-2">
                    <div class="px-2.5 h-9 rounded-lg bg-brand-900 grid place-items-center text-white font-black text-sm tracking-wider">XL</div>
                    <div class="w-[2px] h-6 bg-slate-200"></div>
                    <div class="px-3 h-9 rounded-lg bg-emerald-500 grid place-items-center text-white font-black text-sm tracking-wider">HOME</div>
                </div>
            @endif
        </a>

        {{-- Desktop Navigation Links --}}
        <nav class="hidden md:flex items-center gap-1 lg:gap-2 text-sm font-semibold text-slate-700" aria-label="Navigasi Desktop">
            <a href="#hero" class="px-3 py-2 rounded-xl text-slate-700 hover:text-brand-900 hover:bg-slate-100 active:bg-slate-200 transition-all duration-200">Home</a>
            <a href="#paket-xl" class="px-3 py-2 rounded-xl text-slate-700 hover:text-brand-900 hover:bg-slate-100 active:bg-slate-200 transition-all duration-200">Paket Populer</a>
            <a href="#fwa-section" class="px-3 py-2 rounded-xl text-slate-700 hover:text-brand-900 hover:bg-slate-100 active:bg-slate-200 transition-all duration-200">Paket Wireless</a>
            <a href="#produk-lainnya" class="px-3 py-2 rounded-xl text-slate-700 hover:text-brand-900 hover:bg-slate-100 active:bg-slate-200 transition-all duration-200">Produk Lainnya</a>
            <a href="#testimoni" class="px-3 py-2 rounded-xl text-slate-700 hover:text-brand-900 hover:bg-slate-100 active:bg-slate-200 transition-all duration-200">Testimoni</a>
            <a href="#coverage-checker" class="px-3 py-2 rounded-xl text-slate-700 hover:text-brand-900 hover:bg-slate-100 active:bg-slate-200 transition-all duration-200">Cek Area Coverage</a>
            <a href="https://wa.me/6283176405868" target="_blank" rel="noopener noreferrer"
               class="ml-2 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold text-xs shadow-md shadow-emerald-500/20 hover:from-emerald-600 hover:to-teal-700 hover:shadow-lg hover:scale-105 active:scale-95 transition-all duration-200">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                <span>Daftar Sekarang</span>
            </a>
        </nav>

        {{-- Mobile Right Container (WhatsApp CTA + Hamburger Button) --}}
        <div class="md:hidden flex items-center gap-2">
            <a href="https://wa.me/6283176405868" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold text-xs shadow-sm hover:from-emerald-600 hover:to-teal-700 active:scale-95 transition-all shrink-0">
                <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                <span class="whitespace-nowrap">Daftar Sekarang</span>
            </a>

            {{-- Mobile Hamburger Button (Sleek, far right pojok kanan, touch-optimized) --}}
            <button id="btnMenu"
                    class="p-2.5 -mr-1.5 rounded-xl text-slate-700 hover:text-brand-900 hover:bg-slate-100 active:bg-slate-200 transition focus:outline-none focus:ring-2 focus:ring-brand-500 flex items-center justify-center w-11 h-11"
                    style="display: flex; align-items: center; justify-content: center; width: 44px; height: 44px;"
                    aria-label="Buka navigasi menu"
                    aria-controls="mobileNav"
                    aria-expanded="false">
                <div class="w-6 h-4 relative flex flex-col justify-between pointer-events-none" style="width: 24px; height: 16px; display: flex; flex-direction: column; justify-content: space-between;">
                    <span id="navLine1" class="block w-6 h-0.5 bg-slate-800 rounded-full transition-all duration-300 origin-center" style="display: block; width: 24px; height: 2.5px; background-color: #1e293b; border-radius: 9999px;"></span>
                    <span id="navLine2" class="block w-6 h-0.5 bg-slate-800 rounded-full transition-all duration-300 origin-center" style="display: block; width: 24px; height: 2.5px; background-color: #1e293b; border-radius: 9999px;"></span>
                    <span id="navLine3" class="block w-6 h-0.5 bg-slate-800 rounded-full transition-all duration-300 origin-center" style="display: block; width: 24px; height: 2.5px; background-color: #1e293b; border-radius: 9999px;"></span>
                </div>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Drawer --}}
    <nav id="mobileNav" class="md:hidden hidden border-t border-slate-100 bg-white shadow-2xl transition-all duration-300 max-h-[calc(100dvh-4rem)] overflow-y-auto overscroll-contain" style="background-color: #ffffff !important;" aria-label="Navigasi Mobile">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 py-3 sm:py-4 flex flex-col gap-1 text-sm font-semibold">
            <a href="#hero" class="px-4 py-3 rounded-xl flex items-center justify-between text-slate-700 hover:text-brand-900 hover:bg-slate-100 hover:translate-x-1 active:bg-slate-200 transition-all duration-200 group">
                <span>Home</span>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="#paket-xl" class="px-4 py-3 rounded-xl flex items-center justify-between text-slate-700 hover:text-brand-900 hover:bg-slate-100 hover:translate-x-1 active:bg-slate-200 transition-all duration-200 group">
                <span>Paket Populer</span>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="#fwa-section" class="px-4 py-3 rounded-xl flex items-center justify-between text-slate-700 hover:text-brand-900 hover:bg-slate-100 hover:translate-x-1 active:bg-slate-200 transition-all duration-200 group">
                <span>Paket Wireless</span>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="#produk-lainnya" class="px-4 py-3 rounded-xl flex items-center justify-between text-slate-700 hover:text-brand-900 hover:bg-slate-100 hover:translate-x-1 active:bg-slate-200 transition-all duration-200 group">
                <span>Produk Lainnya</span>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="#testimoni" class="px-4 py-3 rounded-xl flex items-center justify-between text-slate-700 hover:text-brand-900 hover:bg-slate-100 hover:translate-x-1 active:bg-slate-200 transition-all duration-200 group">
                <span>Testimoni</span>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="#coverage-checker" class="px-4 py-3 rounded-xl flex items-center justify-between text-slate-700 hover:text-brand-900 hover:bg-slate-100 hover:translate-x-1 active:bg-slate-200 transition-all duration-200 group">
                <span>Cek Area Coverage</span>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <div class="pt-2.5 mt-1 border-t border-slate-100">
                <a href="https://wa.me/6283176405868" target="_blank" rel="noopener noreferrer"
                   class="w-full min-h-[44px] py-3 px-3 sm:px-4 rounded-xl sm:rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-emerald-500/20 flex items-center justify-center gap-2 hover:from-emerald-600 hover:to-teal-700 active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    <span class="text-center leading-tight">Daftar Sekarang via WhatsApp</span>
                </a>
            </div>
        </div>
    </nav>
</header>
