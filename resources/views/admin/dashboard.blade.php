<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Dashboard CMS — XLHOME</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen">

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-50 bg-slate-950/80 backdrop-blur border-b border-white/10 px-4 sm:px-8 py-3.5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-brand-900 grid place-items-center text-white font-black text-xs">XL</div>
            <div class="w-[2px] h-5 bg-white/20"></div>
            <div class="px-2 h-8 rounded-lg bg-emerald-500 grid place-items-center text-white font-black text-xs tracking-wider">HOME</div>
            <span class="ml-2 font-bold text-sm tracking-wide text-cyan-300 hidden sm:inline">CMS Manager — XLHOME</span>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="document.getElementById('passwordModal').classList.remove('hidden')"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 text-xs font-semibold transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <span>Ubah Sandi</span>
            </button>

            <a href="{{ url('/') }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/15 text-xs font-semibold text-slate-200 transition">
                <span>Lihat Web</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="px-3.5 py-1.5 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 text-xs font-bold transition">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    {{-- Main Container --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-8 py-8">

        {{-- Page Heading --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-white">Kelola Poster &amp; Banner</h1>
                <p class="text-slate-400 text-sm mt-1">Ubah poster dan banner yang tampil di halaman depan. Anda dapat mengunggah file gambar langsung atau memasukkan URL gambar.</p>
            </div>
            <div>
                <button type="submit" form="postersForm"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 text-slate-950 font-black px-6 py-3 rounded-xl shadow-lg transition duration-200 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Semua Perubahan</span>
                </button>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <a href="{{ url('/') }}" target="_blank" class="underline text-xs text-emerald-300 font-bold">Cek Hasil di Landing Page &rarr;</a>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm flex items-center gap-3">
                <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
                <p class="font-bold mb-1">Periksa kembali inputan Anda:</p>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Edit Posters --}}
        <form id="postersForm" method="POST" action="{{ route('admin.posters.update') }}" enctype="multipart/form-data">
            @csrf

            {{-- Branding Section (Logo & Favicon) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                {{-- Logo Card --}}
                @php
                    $logoKey   = 'site_logo';
                    $logoSlot  = $slots[$logoKey];
                    $logoIsCustom = !empty($saved[$logoKey]);
                    $logoUrl   = $logoIsCustom ? $saved[$logoKey] : '';
                    if ($logoUrl && str_starts_with($logoUrl, '/uploads/')) {
                        $cleanP = explode('?', $logoUrl)[0];
                        if (file_exists(public_path(ltrim($cleanP, '/')))) {
                            $logoUrl = $cleanP . '?v=' . filemtime(public_path(ltrim($cleanP, '/')));
                        }
                    }
                @endphp
                <div class="bg-slate-950/60 border border-cyan-500/30 rounded-2xl p-5 hover:border-cyan-400/50 transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-cyan-400/10 text-cyan-300 border border-cyan-400/20">Navbar / Header</span>
                            @if($logoIsCustom)
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Custom</span>
                            @else
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-white/5">Default (teks)</span>
                            @endif
                        </div>
                        <h3 class="font-extrabold text-base text-white">{{ $logoSlot['label'] }}</h3>
                        <p class="text-slate-400 text-xs mt-0.5 leading-relaxed mb-4">{{ $logoSlot['description'] }}</p>

                        {{-- Preview logo --}}
                        <div class="w-full h-24 rounded-xl bg-slate-900/90 border border-white/10 flex items-center justify-center overflow-hidden mb-4 p-2">
                            @if($logoUrl)
                                <img src="{{ $logoUrl }}" id="preview_{{ $logoKey }}"
                                     alt="Logo Preview" class="max-h-full max-w-full object-contain">
                            @else
                                <div id="preview_{{ $logoKey }}" class="flex items-center gap-2">
                                    <div class="px-2.5 h-9 rounded-lg bg-brand-900 grid place-items-center text-white font-black text-sm tracking-wider">XL</div>
                                    <div class="w-[2px] h-6 bg-slate-300"></div>
                                    <div class="px-3 h-9 rounded-lg bg-emerald-500 grid place-items-center text-white font-black text-sm tracking-wider">HOME</div>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Upload File Logo (Format WebP/PNG Background Putih)</label>
                                <input type="file" name="file_{{ $logoKey }}" accept="image/*"
                                       onchange="previewFile(event, 'preview_{{ $logoKey }}')"
                                       class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-cyan-500/20 file:text-cyan-300 hover:file:bg-cyan-500/30 file:cursor-pointer cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Atau Gunakan URL</label>
                                <input type="url" name="url_{{ $logoKey }}"
                                       value="{{ $logoIsCustom && !str_starts_with($saved[$logoKey], '/uploads/') ? $saved[$logoKey] : '' }}"
                                       placeholder="https://..."
                                       class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-2 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-cyan-400">
                            </div>
                        </div>
                    </div>

                    @if($logoIsCustom)
                        <div class="mt-4 pt-3 border-t border-white/5">
                            <label class="flex items-center gap-2 cursor-pointer text-xs text-rose-300 hover:text-rose-200">
                                <input type="checkbox" name="reset_{{ $logoKey }}" value="1" class="rounded border-slate-700 text-rose-500 focus:ring-rose-500">
                                <span>Reset ke logo teks bawaan</span>
                            </label>
                        </div>
                    @endif
                </div>

                {{-- Favicon Card --}}
                @php
                    $favKey   = 'site_favicon';
                    $favSlot  = $slots[$favKey];
                    $favIsCustom = !empty($saved[$favKey]);
                    $favUrl   = $favIsCustom ? $saved[$favKey] : ($logoUrl ?: '/favicon.ico');
                @endphp
                <div class="bg-slate-950/60 border border-cyan-500/30 rounded-2xl p-5 hover:border-cyan-400/50 transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-cyan-400/10 text-cyan-300 border border-cyan-400/20">Browser Tab</span>
                            @if($favIsCustom)
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Custom</span>
                            @else
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-white/5">Default / Ikut Logo</span>
                            @endif
                        </div>
                        <h3 class="font-extrabold text-base text-white">{{ $favSlot['label'] }}</h3>
                        <p class="text-slate-400 text-xs mt-0.5 leading-relaxed mb-4">{{ $favSlot['description'] }}</p>

                        {{-- Browser Tab Mockup Preview --}}
                        <div class="w-full h-24 rounded-xl bg-slate-900/90 border border-white/10 flex items-center justify-center mb-4 p-2">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-800 border border-white/10 shadow-sm text-xs text-slate-200">
                                <img src="{{ $favUrl }}" id="preview_{{ $favKey }}"
                                     alt="Favicon Preview" class="w-5 h-5 object-contain">
                                <span class="font-semibold text-[11px] truncate max-w-[140px]">XLHOME — Solusi...</span>
                                <span class="text-slate-500 text-[10px] ml-1">&times;</span>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Upload File Favicon (PNG/WebP/ICO Transparan)</label>
                                <input type="file" name="file_{{ $favKey }}" accept="image/*"
                                       onchange="previewFile(event, 'preview_{{ $favKey }}')"
                                       class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-cyan-500/20 file:text-cyan-300 hover:file:bg-cyan-500/30 file:cursor-pointer cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Atau Gunakan URL</label>
                                <input type="url" name="url_{{ $favKey }}"
                                       value="{{ $favIsCustom && !str_starts_with($saved[$favKey], '/uploads/') ? $saved[$favKey] : '' }}"
                                       placeholder="https://..."
                                       class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-2 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-cyan-400">
                            </div>
                        </div>
                    </div>

                    @if($favIsCustom)
                        <div class="mt-4 pt-3 border-t border-white/5">
                            <label class="flex items-center gap-2 cursor-pointer text-xs text-rose-300 hover:text-rose-200">
                                <input type="checkbox" name="reset_{{ $favKey }}" value="1" class="rounded border-slate-700 text-rose-500 focus:ring-rose-500">
                                <span>Reset ke favicon bawaan</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Pengaturan Tombol Cek Coverage --}}
            <div class="mb-8">
                <div class="bg-slate-950/60 border border-cyan-500/30 rounded-2xl p-5 hover:border-cyan-400/50 transition duration-200">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-cyan-400/10 text-cyan-300 border border-cyan-400/20">Interaktif CTA</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Coverage Section</span>
                            </div>
                            <h3 class="font-extrabold text-base text-white flex items-center gap-2">
                                <span>🔘</span>
                                <span>Ukuran Tombol Cek Coverage</span>
                            </h3>
                            <p class="text-slate-400 text-xs mt-1">Sesuaikan ukuran tombol Cek Coverage (form coverage, tombol melayang/floating, dan tombol hero) agar pas dengan preferensi tampilan.</p>
                        </div>
                    </div>

                    @php
                        $currentBtnSize = $coverageButtonSize ?? \App\Services\PosterService::getCoverageButtonSize();
                    @endphp

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-7">
                            <label class="block text-xs font-bold text-slate-300 mb-3">Pilih Ukuran Tombol:</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach([
                                    'sm' => ['label' => 'Kecil', 'desc' => 'Compact (sm)', 'classes' => 'py-2 px-4 text-xs rounded-xl'],
                                    'md' => ['label' => 'Sedang', 'desc' => 'Standar (md)', 'classes' => 'py-3.5 px-6 text-sm rounded-2xl'],
                                    'lg' => ['label' => 'Besar', 'desc' => 'Prominen (lg)', 'classes' => 'py-4.5 px-8 text-base rounded-2xl'],
                                    'xl' => ['label' => 'Jumbo', 'desc' => 'Ekstra (xl)', 'classes' => 'py-6 px-10 text-lg font-black rounded-3xl'],
                                ] as $sKey => $sVal)
                                    <label id="coverage_label_{{ $sKey }}"
                                           class="coverage-size-label relative flex flex-col p-3 rounded-xl border cursor-pointer transition select-none {{ $currentBtnSize === $sKey ? 'bg-cyan-500/15 border-cyan-400 text-white ring-1 ring-cyan-400' : 'bg-slate-900/80 border-white/10 text-slate-300 hover:border-white/20' }}"
                                           onclick="selectCoverageSize('{{ $sKey }}')">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-extrabold text-xs">{{ $sVal['label'] }}</span>
                                            <input type="radio" name="coverage_button_size" value="{{ $sKey }}" {{ $currentBtnSize === $sKey ? 'checked' : '' }} class="text-cyan-500 focus:ring-cyan-400">
                                        </div>
                                        <span class="text-[10px] text-slate-400">{{ $sVal['desc'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Live Preview --}}
                        <div class="lg:col-span-5 bg-slate-900/90 border border-white/10 rounded-2xl p-4 flex flex-col items-center justify-center min-h-[120px]">
                            <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-3">Live Preview Tombol</span>
                            <div id="coverageBtnPreviewContainer" class="w-full flex items-center justify-center">
                                <button type="button" id="coverageBtnPreview" class="bg-gradient-to-r from-cyan-400 to-blue-500 text-white font-extrabold shadow-xl pointer-events-none transition-all duration-200">
                                    Cek Coverage Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Video Section --}}
            <div class="mb-8">
                <div class="mb-4">
                    <h2 class="text-xl font-black text-white flex items-center gap-2">
                        <span class="text-cyan-400">🎬</span>
                        <span>Kelola Video Experience (9:16)</span>
                    </h2>
                    <p class="text-slate-400 text-xs mt-1">Atur file video vertikal dan gambar thumbnail/cover untuk kedua video di landing page.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach([1, 2] as $vIndex)
                        @php
                            $vFileKey = "video_{$vIndex}_file";
                            $vPosterKey = "video_{$vIndex}_poster";
                            $vFileSlot = $slots[$vFileKey];
                            $vPosterSlot = $slots[$vPosterKey];
                            $vFileIsCustom = !empty($saved[$vFileKey]);
                            $vPosterIsCustom = !empty($saved[$vPosterKey]);
                            $vFileUrl = $vFileIsCustom ? $saved[$vFileKey] : $vFileSlot['default'];
                            $vPosterUrl = $vPosterIsCustom ? $saved[$vPosterKey] : $vPosterSlot['default'];
                            $vIsVisible = \App\Services\PosterService::isVisible($vFileKey);
                        @endphp
                        <input type="hidden" name="hide_{{ $vFileKey }}" id="hide_input_{{ $vFileKey }}" value="{{ $vIsVisible ? '0' : '1' }}">
                        <div id="card_{{ $vFileKey }}" class="bg-slate-950/60 border border-blue-500/30 rounded-2xl p-5 hover:border-blue-400/50 transition duration-200 flex flex-col justify-between {{ $vIsVisible ? '' : 'opacity-60 grayscale-[30%]' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-blue-400/10 text-blue-300 border border-blue-400/20">
                                            Video Experience #{{ $vIndex }}
                                        </span>
                                        @if($vFileIsCustom || $vPosterIsCustom)
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Custom</span>
                                        @else
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-white/5">Default</span>
                                        @endif
                                    </div>

                                    {{-- Button Toggle Hide / Show Video --}}
                                    <button type="button" onclick="toggleVisibility('{{ $vFileKey }}')"
                                            id="btn_vis_{{ $vFileKey }}"
                                            title="Klik untuk tampilkan / sembunyikan video ini di web"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer {{ $vIsVisible ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30' }}">
                                        <span id="icon_vis_{{ $vFileKey }}">{!! $vIsVisible ? '👁️' : '🚫' !!}</span>
                                        <span id="text_vis_{{ $vFileKey }}">{{ $vIsVisible ? 'Tampil' : 'Disembunyikan' }}</span>
                                    </button>
                                </div>

                                {{-- Video & Poster Previews side by side --}}
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    {{-- Video Player Preview --}}
                                    <div class="flex flex-col">
                                        <span class="text-[11px] font-semibold text-slate-300 mb-1">Preview Video</span>
                                        <div class="relative rounded-xl overflow-hidden bg-slate-900 border border-white/10 aspect-[9/16] flex items-center justify-center">
                                            <video id="preview_{{ $vFileKey }}" controls playsinline preload="metadata"
                                                   poster="{{ $vPosterUrl }}"
                                                   class="w-full h-full object-cover">
                                                <source src="{{ $vFileUrl }}" type="video/mp4">
                                            </video>
                                        </div>
                                    </div>

                                    {{-- Poster Thumbnail Preview --}}
                                    <div class="flex flex-col">
                                        <span class="text-[11px] font-semibold text-slate-300 mb-1">Preview Thumbnail Cover</span>
                                        <div class="relative rounded-xl overflow-hidden bg-slate-900 border border-white/10 aspect-[9/16] flex items-center justify-center">
                                            <img src="{{ $vPosterUrl }}" id="preview_{{ $vPosterKey }}"
                                                 alt="Cover Video {{ $vIndex }}" class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                </div>

                                {{-- Controls Video File --}}
                                <div class="p-3.5 rounded-xl bg-slate-900/60 border border-white/5 space-y-2 mb-3">
                                    <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        Sumber File Video
                                    </span>
                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Upload Video Baru (MP4/WebM maks 64MB)</label>
                                        <input type="file" name="file_{{ $vFileKey }}" accept="video/mp4,video/webm,video/ogg"
                                               onchange="previewVideo(event, 'preview_{{ $vFileKey }}')"
                                               class="w-full text-xs text-slate-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-blue-500/20 file:text-blue-300 hover:file:bg-blue-500/30 file:cursor-pointer cursor-pointer">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Atau Gunakan URL Video</label>
                                        <input type="url" name="url_{{ $vFileKey }}"
                                               value="{{ $vFileIsCustom && !str_starts_with($saved[$vFileKey], '/uploads/') ? $saved[$vFileKey] : '' }}"
                                               placeholder="https://..."
                                               class="w-full text-xs rounded-lg bg-slate-950/80 border border-white/10 px-3 py-1.5 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-blue-400">
                                    </div>
                                    @if($vFileIsCustom)
                                        <label class="flex items-center gap-1.5 cursor-pointer text-[11px] text-rose-300 hover:text-rose-200 pt-1">
                                            <input type="checkbox" name="reset_{{ $vFileKey }}" value="1" class="rounded border-slate-700 text-rose-500 focus:ring-rose-500">
                                            <span>Reset video ke bawaan</span>
                                        </label>
                                    @endif
                                </div>

                                {{-- Controls Thumbnail Poster --}}
                                <div class="p-3.5 rounded-xl bg-slate-900/60 border border-white/5 space-y-2">
                                    <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        Cover / Thumbnail Gambar
                                    </span>
                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Upload Thumbnail Baru (Gambar)</label>
                                        <input type="file" name="file_{{ $vPosterKey }}" accept="image/*"
                                               onchange="previewFile(event, 'preview_{{ $vPosterKey }}')"
                                               class="w-full text-xs text-slate-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-cyan-500/20 file:text-cyan-300 hover:file:bg-cyan-500/30 file:cursor-pointer cursor-pointer">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Atau Gunakan URL Thumbnail</label>
                                        <input type="url" name="url_{{ $vPosterKey }}"
                                               value="{{ $vPosterIsCustom && !str_starts_with($saved[$vPosterKey], '/uploads/') ? $saved[$vPosterKey] : '' }}"
                                               placeholder="https://..."
                                               class="w-full text-xs rounded-lg bg-slate-950/80 border border-white/10 px-3 py-1.5 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-cyan-400">
                                    </div>
                                    @if($vPosterIsCustom)
                                        <label class="flex items-center gap-1.5 cursor-pointer text-[11px] text-rose-300 hover:text-rose-200 pt-1">
                                            <input type="checkbox" name="reset_{{ $vPosterKey }}" value="1" class="rounded border-slate-700 text-rose-500 focus:ring-rose-500">
                                            <span>Reset thumbnail ke bawaan</span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Poster & Banner Grid --}}
            <div class="mb-4">
                <h2 class="text-xl font-black text-white flex items-center gap-2">
                    <span class="text-cyan-400">🖼️</span>
                    <span>Kelola Banner &amp; Poster Promo</span>
                </h2>
                <p class="text-slate-400 text-xs mt-1">Ubah banner promo hero, paket wireless FWA, dan promo spesial.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($slots as $key => $slot)
                    @if(!empty($slot['is_logo']) || !empty($slot['is_video'])) @continue @endif
                    @php
                        $isCustom = !empty($saved[$key]);
                        $currentUrl = $isCustom ? $saved[$key] : $slot['default'];
                        $isVisible = \App\Services\PosterService::isVisible($key);
                    @endphp

                    <input type="hidden" name="hide_{{ $key }}" id="hide_input_{{ $key }}" value="{{ $isVisible ? '0' : '1' }}">

                    <div id="card_{{ $key }}" class="bg-slate-950/60 border border-white/10 rounded-2xl p-5 flex flex-col justify-between hover:border-cyan-500/40 transition duration-200 {{ $isVisible ? '' : 'opacity-60 grayscale-[30%]' }}">
                        
                        <div>
                            {{-- Header Card --}}
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <div>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-cyan-400/10 text-cyan-300 border border-cyan-400/20">
                                            {{ $slot['section'] }}
                                        </span>
                                        @if($isCustom)
                                            <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                                Custom
                                            </span>
                                        @else
                                            <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-white/5">
                                                Default
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="font-extrabold text-base text-white">{{ $slot['label'] }}</h3>
                                    <p class="text-slate-400 text-xs mt-0.5 leading-relaxed">{{ $slot['description'] }}</p>
                                </div>

                                {{-- Button Toggle Hide / Show Banner --}}
                                <button type="button" onclick="toggleVisibility('{{ $key }}')"
                                        id="btn_vis_{{ $key }}"
                                        title="Klik untuk tampilkan / sembunyikan banner ini di web"
                                        class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer {{ $isVisible ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30' }}">
                                    <span id="icon_vis_{{ $key }}">{!! $isVisible ? '👁️' : '🚫' !!}</span>
                                    <span id="text_vis_{{ $key }}">{{ $isVisible ? 'Tampil' : 'Disembunyikan' }}</span>
                                </button>
                            </div>

                            {{-- Image Preview --}}
                            <div class="relative rounded-xl overflow-hidden bg-slate-900 border border-white/10 mb-4 aspect-video flex items-center justify-center group">
                                <img src="{{ $currentUrl }}" alt="{{ $slot['label'] }}"
                                     id="preview_{{ $key }}"
                                     class="w-full h-full object-contain p-1">

                                <a href="{{ $currentUrl }}" target="_blank"
                                   class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-xs font-bold text-white gap-1.5 backdrop-blur-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Buka Ukuran Penuh
                                </a>
                            </div>

                            {{-- Option 1: File Upload --}}
                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Upload File Baru</label>
                                <input type="file" name="file_{{ $key }}" accept="image/*"
                                       onchange="previewFile(event, 'preview_{{ $key }}')"
                                       class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-cyan-500/20 file:text-cyan-300 hover:file:bg-cyan-500/30 file:cursor-pointer cursor-pointer">
                            </div>

                            {{-- Option 2: Image URL --}}
                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Atau Gunakan URL Gambar</label>
                                <input type="url" name="url_{{ $key }}"
                                       value="{{ $isCustom && !str_starts_with($saved[$key], '/uploads/') ? $saved[$key] : '' }}"
                                       placeholder="https://..."
                                       class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-2 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-cyan-400">
                            </div>
                        </div>

                        {{-- Reset Option --}}
                        @if($isCustom)
                            <div class="pt-3 border-t border-white/5 flex items-center justify-between">
                                <label class="flex items-center gap-2 cursor-pointer text-xs text-rose-300 hover:text-rose-200">
                                    <input type="checkbox" name="reset_{{ $key }}" value="1" class="rounded border-slate-700 text-rose-500 focus:ring-rose-500">
                                    <span>Reset ke gambar bawaan</span>
                                </label>
                            </div>
                        @endif

                    </div>
                @endforeach

            </div>

            {{-- Testimonial Section --}}
            <div class="mt-12 mb-8">
                <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-black text-white flex items-center gap-2">
                            <span class="text-emerald-400">💬</span>
                            <span>Kelola Komentar &amp; Testimoni Pelanggan</span>
                        </h2>
                        <p class="text-slate-400 text-xs mt-1">Ubah nama, peran/pekerjaan, isi ulasan pelanggan, serta foto profil untuk section ulasan.</p>
                    </div>
                    <button type="button" onclick="addTestimonial()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-500/30 text-xs font-bold transition cursor-pointer self-start sm:self-auto">
                        <span>➕</span>
                        <span>Tambah Komentar Baru</span>
                    </button>
                </div>

                <div id="testimonialsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($testimonials as $idx => $t)
                        @php
                            $tHidden = !empty($t['is_hidden']);
                        @endphp
                        <div id="testi_card_{{ $idx }}" class="bg-slate-950/60 border border-emerald-500/30 rounded-2xl p-5 hover:border-emerald-400/50 transition duration-200 flex flex-col justify-between {{ $tHidden ? 'opacity-60 grayscale-[30%]' : '' }}">
                            <input type="hidden" name="testimonials[{{ $idx }}][id]" value="{{ $t['id'] ?? ('testi_' . ($idx + 1)) }}">
                            <input type="hidden" name="testimonials[{{ $idx }}][img]" id="testi_img_{{ $idx }}" value="{{ $t['img'] }}">
                            <input type="hidden" name="testimonials[{{ $idx }}][is_hidden]" id="testi_hide_input_{{ $idx }}" value="{{ $tHidden ? '1' : '0' }}">

                            <div>
                                {{-- Card Header with Actions --}}
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-400/10 text-emerald-300 border border-emerald-400/20">
                                        Komentar #<span class="testi-index-label">{{ $idx + 1 }}</span>
                                    </span>

                                    <div class="flex items-center gap-2">
                                        {{-- Toggle Hide / Show Button --}}
                                        <button type="button" onclick="toggleTestiVisibility({{ $idx }})"
                                                id="testi_btn_vis_{{ $idx }}"
                                                title="Klik untuk tampilkan / sembunyikan komentar ini di web"
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer {{ $tHidden ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30' }}">
                                            <span id="testi_icon_vis_{{ $idx }}">{!! $tHidden ? '🚫' : '👁️' !!}</span>
                                            <span id="testi_text_vis_{{ $idx }}">{{ $tHidden ? 'Disembunyikan' : 'Tampil' }}</span>
                                        </button>

                                        {{-- Delete Button --}}
                                        <button type="button" onclick="removeTestimonial({{ $idx }})"
                                                title="Hapus komentar ini"
                                                class="px-2 py-1 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/20 text-xs font-bold transition cursor-pointer">
                                            🗑️
                                        </button>
                                    </div>
                                </div>

                                {{-- Profile Preview & Name/Role Inputs --}}
                                <div class="flex items-start gap-4 mb-4">
                                    <div class="shrink-0 w-14 h-14 rounded-full overflow-hidden bg-slate-900 border-2 border-emerald-400 flex items-center justify-center">
                                        <img src="{{ $t['img'] }}" id="preview_avatar_{{ $idx }}"
                                             alt="{{ $t['name'] }}" class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1 space-y-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-300 mb-0.5">Nama Pelanggan</label>
                                            <input type="text" name="testimonials[{{ $idx }}][name]" value="{{ $t['name'] }}" required
                                                   class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-1.5 text-white outline-none focus:ring-1 focus:ring-emerald-400">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-300 mb-0.5">Profesi / Role</label>
                                            <input type="text" name="testimonials[{{ $idx }}][role]" value="{{ $t['role'] }}"
                                                   placeholder="Contoh: UI/UX Designer, Karyawan Swasta"
                                                   class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-1.5 text-white outline-none focus:ring-1 focus:ring-emerald-400">
                                        </div>
                                    </div>
                                </div>

                                {{-- Review Text Input --}}
                                <div class="mb-4">
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-0.5">Isi Komentar / Ulasan</label>
                                    <textarea name="testimonials[{{ $idx }}][text]" rows="3" required
                                              class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 p-3 text-white placeholder-slate-500 outline-none focus:ring-1 focus:ring-emerald-400 leading-relaxed">{{ $t['text'] }}</textarea>
                                </div>

                                {{-- Avatar Photo Upload / URL --}}
                                <div class="p-3 rounded-xl bg-slate-900/60 border border-white/5 space-y-2">
                                    <span class="text-[11px] font-bold text-slate-300 block">Ganti Foto Profil</span>
                                    <div>
                                        <input type="file" name="file_testimonial_{{ $idx }}" accept="image/*"
                                               onchange="previewFile(event, 'preview_avatar_{{ $idx }}')"
                                               class="w-full text-xs text-slate-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-emerald-500/20 file:text-emerald-300 hover:file:bg-emerald-500/30 file:cursor-pointer cursor-pointer">
                                    </div>
                                    <div>
                                        <input type="url" name="url_testimonial_{{ $idx }}"
                                               placeholder="Atau URL foto: https://..."
                                               class="w-full text-xs rounded-lg bg-slate-950/80 border border-white/10 px-3 py-1.5 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-emerald-400">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Social Media Section --}}
            <div class="mt-12 mb-8">
                <div class="mb-4">
                    <h2 class="text-xl font-black text-white flex items-center gap-2">
                        <span class="text-sky-400">🔗</span>
                        <span>Kelola Link Sosial Media Footer</span>
                    </h2>
                    <p class="text-slate-400 text-xs mt-1">Ubah link akun media sosial yang tampil di bagian footer website atau sembunyikan jika tidak digunakan.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($socials as $sKey => $sItem)
                        @php
                            $sHidden = !empty($sItem['is_hidden']);
                        @endphp
                        <div id="social_card_{{ $sKey }}" class="bg-slate-950/60 border border-white/10 rounded-2xl p-5 hover:border-sky-400/40 transition duration-200 flex flex-col justify-between {{ $sHidden ? 'opacity-60 grayscale-[30%]' : '' }}">
                            <input type="hidden" name="socials[{{ $sKey }}][is_hidden]" id="social_hide_input_{{ $sKey }}" value="{{ $sHidden ? '1' : '0' }}">

                            <div>
                                {{-- Card Header --}}
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white">
                                            {!! \App\Services\SocialService::svg($sKey) !!}
                                        </div>
                                        <h3 class="font-extrabold text-sm text-white">{{ $sItem['label'] }}</h3>
                                    </div>

                                    {{-- Toggle Hide / Show Button --}}
                                    <button type="button" onclick="toggleSocialVisibility('{{ $sKey }}')"
                                            id="social_btn_vis_{{ $sKey }}"
                                            title="Klik untuk tampilkan / sembunyikan di footer"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer {{ $sHidden ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30' }}">
                                        <span id="social_icon_vis_{{ $sKey }}">{!! $sHidden ? '🚫' : '👁️' !!}</span>
                                        <span id="social_text_vis_{{ $sKey }}">{{ $sHidden ? 'Sembunyi' : 'Tampil' }}</span>
                                    </button>
                                </div>

                                {{-- URL Input --}}
                                <div class="space-y-1 mt-3">
                                    <label class="block text-[11px] font-semibold text-slate-300">Link / URL {{ $sItem['label'] }}</label>
                                    <input type="text" name="socials[{{ $sKey }}][url]" value="{{ $sItem['url'] }}"
                                           placeholder="{{ $sKey === 'email' ? 'mailto:contoh@email.com' : 'https://...' }}"
                                           class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-2 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-sky-400">
                                </div>
                            </div>

                            @if(!empty($sItem['url']))
                                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between text-[11px]">
                                    <a href="{{ $sItem['url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="text-cyan-400 hover:text-cyan-300 inline-flex items-center gap-1 transition">
                                        <span>Tes Buka Link</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Bottom Floating Bar --}}
            <div class="sticky bottom-4 mt-8 bg-slate-950/90 backdrop-blur-xl border border-white/10 rounded-2xl p-4 shadow-2xl flex items-center justify-between">
                <span class="text-xs text-slate-400 hidden sm:inline">Perubahan disimpan langsung ke file data tanpa database.</span>
                <button type="submit"
                        class="w-full sm:w-auto ml-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 text-slate-950 font-black px-8 py-3 rounded-xl shadow-lg transition duration-200 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>

    </main>

    {{-- Modal Ubah Kata Sandi --}}
    <div id="passwordModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="w-full max-w-md bg-slate-900 border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl relative">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-cyan-500/20 text-cyan-400 grid place-items-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h2 class="text-lg font-bold text-white">Ubah Kata Sandi Admin</h2>
                </div>
                <button type="button" onclick="document.getElementById('passwordModal').classList.add('hidden')"
                        class="text-slate-400 hover:text-white transition p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-white placeholder-slate-500 text-sm outline-none focus:ring-2 focus:ring-cyan-400 focus:border-transparent transition"
                           placeholder="Masukkan kata sandi lama">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">Kata Sandi Baru</label>
                    <input type="password" name="password" required minlength="8"
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-white placeholder-slate-500 text-sm outline-none focus:ring-2 focus:ring-cyan-400 focus:border-transparent transition"
                           placeholder="Minimal 8 karakter">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required minlength="8"
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-white placeholder-slate-500 text-sm outline-none focus:ring-2 focus:ring-cyan-400 focus:border-transparent transition"
                           placeholder="Ulangi kata sandi baru">
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('passwordModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 text-slate-950 text-xs font-black transition shadow-lg cursor-pointer">
                        Perbarui Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function toggleVisibility(key) {
        const input = document.getElementById('hide_input_' + key);
        const btn = document.getElementById('btn_vis_' + key);
        const icon = document.getElementById('icon_vis_' + key);
        const text = document.getElementById('text_vis_' + key);
        const card = document.getElementById('card_' + key);

        if (!input) return;

        const currentlyHidden = input.value === '1';
        if (currentlyHidden) {
            // Ubah ke Show (Tampil)
            input.value = '0';
            if (text) text.innerText = 'Tampil';
            if (icon) icon.innerText = '👁️';
            if (btn) {
                btn.className = 'shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30';
            }
            if (card) {
                card.classList.remove('opacity-60', 'grayscale-[30%]');
            }
        } else {
            // Ubah ke Hide (Disembunyikan)
            input.value = '1';
            if (text) text.innerText = 'Disembunyikan';
            if (icon) icon.innerText = '🚫';
            if (btn) {
                btn.className = 'shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30';
            }
            if (card) {
                card.classList.add('opacity-60', 'grayscale-[30%]');
            }
        }
    }

    function previewVideo(event, videoId) {
        const file = event.target.files[0];
        if (!file) return;
        const video = document.getElementById(videoId);
        if (video) {
            const url = URL.createObjectURL(file);
            video.src = url;
            video.load();
        }
    }

    function previewFile(event, previewId) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const el = document.getElementById(previewId);
            if (!el) return;
            // Jika target adalah div (placeholder logo), ganti dengan <img>
            if (el.tagName === 'DIV') {
                const img = document.createElement('img');
                img.id = previewId;
                img.src = e.target.result;
                img.alt = 'Logo Preview';
                img.className = 'max-h-full max-w-full object-contain p-2';
                el.parentNode.replaceChild(img, el);
            } else {
                el.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }

    function toggleTestiVisibility(idx) {
        const input = document.getElementById('testi_hide_input_' + idx);
        const btn = document.getElementById('testi_btn_vis_' + idx);
        const icon = document.getElementById('testi_icon_vis_' + idx);
        const text = document.getElementById('testi_text_vis_' + idx);
        const card = document.getElementById('testi_card_' + idx);

        if (!input) return;

        const isHidden = input.value === '1';
        if (isHidden) {
            input.value = '0';
            if (text) text.innerText = 'Tampil';
            if (icon) icon.innerText = '👁️';
            if (btn) {
                btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30';
            }
            if (card) card.classList.remove('opacity-60', 'grayscale-[30%]');
        } else {
            input.value = '1';
            if (text) text.innerText = 'Disembunyikan';
            if (icon) icon.innerText = '🚫';
            if (btn) {
                btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30';
            }
            if (card) card.classList.add('opacity-60', 'grayscale-[30%]');
        }
    }

    function removeTestimonial(idx) {
        const card = document.getElementById('testi_card_' + idx);
        if (card && confirm('Yakin ingin menghapus komentar ini?')) {
            card.remove();
        }
    }

    let nextTestiIndex = {{ count($testimonials) }};
    function addTestimonial() {
        const idx = nextTestiIndex++;
        const container = document.getElementById('testimonialsContainer');
        const defaultImg = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop';
        
        const html = `
            <div id="testi_card_${idx}" class="bg-slate-950/60 border border-emerald-500/30 rounded-2xl p-5 hover:border-emerald-400/50 transition duration-200 flex flex-col justify-between">
                <input type="hidden" name="testimonials[${idx}][id]" value="testi_${Date.now()}">
                <input type="hidden" name="testimonials[${idx}][img]" id="testi_img_${idx}" value="${defaultImg}">
                <input type="hidden" name="testimonials[${idx}][is_hidden]" id="testi_hide_input_${idx}" value="0">

                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-400/10 text-emerald-300 border border-emerald-400/20">
                            Komentar Baru
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleTestiVisibility(${idx})"
                                    id="testi_btn_vis_${idx}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30">
                                <span id="testi_icon_vis_${idx}">👁️</span>
                                <span id="testi_text_vis_${idx}">Tampil</span>
                            </button>
                            <button type="button" onclick="removeTestimonial(${idx})"
                                    class="px-2 py-1 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/20 text-xs font-bold transition cursor-pointer">
                                🗑️
                            </button>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 mb-4">
                        <div class="shrink-0 w-14 h-14 rounded-full overflow-hidden bg-slate-900 border-2 border-emerald-400 flex items-center justify-center">
                            <img src="${defaultImg}" id="preview_avatar_${idx}"
                                 alt="Avatar" class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 space-y-2">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-0.5">Nama Pelanggan</label>
                                <input type="text" name="testimonials[${idx}][name]" value="" placeholder="Nama Pelanggan" required
                                       class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-1.5 text-white outline-none focus:ring-1 focus:ring-emerald-400">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-0.5">Profesi / Role</label>
                                <input type="text" name="testimonials[${idx}][role]" value=""
                                       placeholder="Contoh: Pegawai Swasta, Ibu Rumah Tangga"
                                       class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 px-3 py-1.5 text-white outline-none focus:ring-1 focus:ring-emerald-400">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-[11px] font-semibold text-slate-300 mb-0.5">Isi Komentar / Ulasan</label>
                        <textarea name="testimonials[${idx}][text]" rows="3" required placeholder="Tuliskan ulasan pelanggan..."
                                  class="w-full text-xs rounded-lg bg-slate-900/80 border border-white/10 p-3 text-white placeholder-slate-500 outline-none focus:ring-1 focus:ring-emerald-400 leading-relaxed"></textarea>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-900/60 border border-white/5 space-y-2">
                        <span class="text-[11px] font-bold text-slate-300 block">Foto Profil</span>
                        <div>
                            <input type="file" name="file_testimonial_${idx}" accept="image/*"
                                   onchange="previewFile(event, 'preview_avatar_${idx}')"
                                   class="w-full text-xs text-slate-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-emerald-500/20 file:text-emerald-300 hover:file:bg-emerald-500/30 file:cursor-pointer cursor-pointer">
                        </div>
                        <div>
                            <input type="url" name="url_testimonial_${idx}"
                                   placeholder="Atau URL foto: https://..."
                                   class="w-full text-xs rounded-lg bg-slate-950/80 border border-white/10 px-3 py-1.5 text-white placeholder-slate-600 outline-none focus:ring-1 focus:ring-emerald-400">
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function toggleSocialVisibility(key) {
        const input = document.getElementById('social_hide_input_' + key);
        const card = document.getElementById('social_card_' + key);
        const btn = document.getElementById('social_btn_vis_' + key);
        const icon = document.getElementById('social_icon_vis_' + key);
        const text = document.getElementById('social_text_vis_' + key);

        if (!input || !card || !btn) return;

        const isCurrentlyHidden = input.value === '1';

        if (isCurrentlyHidden) {
            input.value = '0';
            card.classList.remove('opacity-60', 'grayscale-[30%]');
            btn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30';
            if (icon) icon.textContent = '👁️';
            if (text) text.textContent = 'Tampil';
        } else {
            input.value = '1';
            card.classList.add('opacity-60', 'grayscale-[30%]');
            btn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-rose-500/20 text-rose-300 border border-rose-500/40 hover:bg-rose-500/30';
            if (icon) icon.textContent = '🚫';
            if (text) text.textContent = 'Sembunyi';
        }
    }

    const coverageSizeClasses = {
        sm: 'py-2 px-4 text-xs rounded-xl',
        md: 'py-3.5 px-6 text-sm rounded-2xl',
        lg: 'py-4.5 px-8 text-base rounded-2xl',
        xl: 'py-6 px-10 text-lg font-black rounded-3xl'
    };

    function selectCoverageSize(size) {
        const preview = document.getElementById('coverageBtnPreview');
        if (!preview) return;

        // Reset radio buttons state visually
        document.querySelectorAll('.coverage-size-label').forEach(el => {
            el.className = 'coverage-size-label relative flex flex-col p-3 rounded-xl border cursor-pointer transition select-none bg-slate-900/80 border-white/10 text-slate-300 hover:border-white/20';
        });

        const activeLabel = document.getElementById('coverage_label_' + size);
        if (activeLabel) {
            activeLabel.className = 'coverage-size-label relative flex flex-col p-3 rounded-xl border cursor-pointer transition select-none bg-cyan-500/15 border-cyan-400 text-white ring-1 ring-cyan-400';
            const radio = activeLabel.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }

        // Remove old classes from preview button
        Object.values(coverageSizeClasses).forEach(cls => {
            cls.split(' ').forEach(c => preview.classList.remove(c));
        });

        // Add new classes
        if (coverageSizeClasses[size]) {
            coverageSizeClasses[size].split(' ').forEach(c => preview.classList.add(c));
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const checked = document.querySelector('input[name="coverage_button_size"]:checked');
        if (checked) {
            selectCoverageSize(checked.value);
        } else {
            selectCoverageSize('md');
        }
    });
    </script>

</body>
</html>
