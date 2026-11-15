<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Dashboard CMS — XLHome</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen">

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-50 bg-slate-950/80 backdrop-blur border-b border-white/10 px-4 sm:px-8 py-3.5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-brand-900 grid place-items-center text-white font-black text-xs">Xl</div>
            <div class="w-[2px] h-5 bg-white/20"></div>
            <div class="w-9 h-8 rounded-lg bg-emerald-500 grid place-items-center text-white font-black text-xs">Home</div>
            <span class="ml-2 font-bold text-sm tracking-wide text-cyan-300 hidden sm:inline">CMS Manager</span>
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
                                    <div class="w-9 h-9 rounded-md bg-brand-900 grid place-items-center text-white font-black text-xs">Xl</div>
                                    <div class="w-[2px] h-6 bg-slate-300"></div>
                                    <div class="w-10 h-9 rounded-md bg-emerald-500 grid place-items-center text-white font-black text-xs">Home</div>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Upload File Logo (PNG/WebP Transparan)</label>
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
                                <span class="font-semibold text-[11px] truncate max-w-[140px]">XLHome — Solusi...</span>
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

            {{-- Poster & Banner Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($slots as $key => $slot)
                    @if(!empty($slot['is_logo'])) @continue @endif
                    @php
                        $isCustom = !empty($saved[$key]);
                        $currentUrl = $isCustom ? $saved[$key] : $slot['default'];
                    @endphp

                    <div class="bg-slate-950/60 border border-white/10 rounded-2xl p-5 flex flex-col justify-between hover:border-cyan-500/40 transition duration-200">
                        
                        <div>
                            {{-- Header Card --}}
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <div>
                                    <span class="text-[10px] uppercase tracking-wider font-extrabold px-2.5 py-0.5 rounded-full bg-cyan-400/10 text-cyan-300 border border-cyan-400/20">
                                        {{ $slot['section'] }}
                                    </span>
                                    <h3 class="font-extrabold text-base text-white mt-1.5">{{ $slot['label'] }}</h3>
                                    <p class="text-slate-400 text-xs mt-0.5 leading-relaxed">{{ $slot['description'] }}</p>
                                </div>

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
    </script>

</body>
</html>
