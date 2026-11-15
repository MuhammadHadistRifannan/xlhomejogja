{{-- Video Highlight --}}
@php
    $showVideo1 = \App\Services\PosterService::isVisible('video_1_file');
    $showVideo2 = \App\Services\PosterService::isVisible('video_2_file');
@endphp

@if($showVideo1 || $showVideo2)
<section id="video-highlight" class="scroll-mt-20 py-16 bg-gradient-to-b from-[#04133b] via-[#071d5c] to-[#0a2b7a] overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-12">
            <p class="text-cyan-300 uppercase tracking-[4px] text-xs font-bold">XLHOME EXPERIENCE</p>
            <h2 class="mt-3 text-3xl sm:text-5xl font-extrabold text-white leading-tight">
                Internet Rumah Cepat <br>Untuk Semua Aktivitas
            </h2>
            <p class="mt-4 text-blue-100 max-w-2xl mx-auto">
                Streaming, gaming, belajar online, meeting dan hiburan keluarga jadi lebih nyaman dengan koneksi stabil.
            </p>
        </div>

        <div class="grid {{ $showVideo1 && $showVideo2 ? 'md:grid-cols-2' : 'max-w-md mx-auto grid-cols-1' }} gap-8">
            @if($showVideo1)
            <div class="relative rounded-[32px] overflow-hidden shadow-2xl">
                <video class="w-full aspect-[9/16] object-cover relative z-20" controls playsinline preload="metadata"
                       poster="{{ \App\Services\PosterService::get('video_1_poster') }}">
                    <source src="{{ \App\Services\PosterService::get('video_1_file') }}" type="video/mp4">
                </video>
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent z-30"></div>
            </div>
            @endif

            @if($showVideo2)
            <div class="relative rounded-[32px] overflow-hidden shadow-2xl">
                <video class="w-full aspect-[9/16] object-cover relative z-20" controls playsinline preload="metadata"
                       poster="{{ \App\Services\PosterService::get('video_2_poster') }}">
                    <source src="{{ \App\Services\PosterService::get('video_2_file') }}" type="video/mp4">
                </video>
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent z-30"></div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif
