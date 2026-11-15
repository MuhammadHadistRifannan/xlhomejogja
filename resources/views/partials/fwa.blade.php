{{-- FWA Wireless Packages --}}
<section id="fwa-section" class="scroll-mt-20">
    <div class="container">

        <div class="section-title">
            <span class="mini-title">FWA XLHOME</span>
            <h2>Paket Wireless</h2>
            <p>Paket Internet Jaringan 5G FWA ( Fixed Wireless Acces) jaringan tanpa kabel</p>
        </div>

        @if(\App\Services\PosterService::isVisible('fwa_banner_1'))
            <div class="max-w-5xl mx-auto my-8 sm:my-10 px-2 sm:px-0">
                <div class="w-full overflow-hidden rounded-2xl sm:rounded-3xl shadow-md border border-slate-100/90 bg-white hover:shadow-lg transition-shadow duration-300">
                    <img src="{{ \App\Services\PosterService::get('fwa_banner_1') }}"
                         alt="Banner FWA XLHOME"
                         class="w-full max-h-[360px] sm:max-h-[400px] object-cover sm:object-contain mx-auto block">
                </div>
            </div>
        @endif

        {{-- FWA Bulanan 100 Mbps --}}
        <div class="fwa-monthly-card">
            <div class="fwa-monthly-badge">⚡ PAKET FWA BULANAN</div>
            <div class="fwa-monthly-content">
                <div class="fwa-monthly-info">
                    <span class="fwa-small-title">XLHOME</span>
                    <h3>FWA 100 Mbps</h3>
                    <p class="fwa-desc">Internet tanpa kabel dengan koneksi cepat, stabil, dan praktis untuk kebutuhan rumah.</p>
                    <div class="fwa-price">
                        <strong>Rp244.000</strong>
                        <span>/bulan</span>
                    </div>
                    <p class="fwa-ppn">Harga sudah termasuk PPN 11%</p>
                    <a href="https://wa.me/6283176405868?text=Halo%20kak%2C%20saya%20tertarik%20paket%20FWA%20XLHOME%20100%20Mbps%20bulanan." class="fwa-order-btn">
                        <span>Pasang Sekarang</span>
                        <b>&rarr;</b>
                    </a>
                </div>
                <div class="fwa-monthly-features">
                    <div class="fwa-feature">
                        <div class="fwa-feature-icon">📶</div>
                        <div><strong>100 Mbps</strong><small>Internet cepat</small></div>
                    </div>
                    <div class="fwa-feature">
                        <div class="fwa-feature-icon">📡</div>
                        <div><strong>Dual Band</strong><small>2.4 GHz & 5 GHz</small></div>
                    </div>
                    <div class="fwa-feature">
                        <div class="fwa-feature-icon">🛠️</div>
                        <div><strong>Instalasi Rp0</strong><small>Promo terbatas</small></div>
                    </div>
                    <div class="fwa-feature">
                        <div class="fwa-feature-icon">🛡️</div>
                        <div><strong>24/7</strong><small>Layanan pelanggan</small></div>
                    </div>
                </div>
            </div>
            <div class="fwa-monthly-bottom">
                <span>✓ Internet tanpa kabel</span>
                <span>✓ Router Dual Band</span>
                <span>✓ Bebas biaya instalasi*</span>
            </div>
        </div>

        @if(\App\Services\PosterService::isVisible('fwa_banner_3'))
            <div class="max-w-5xl mx-auto my-8 sm:my-12 px-2 sm:px-0">
                <div class="w-full overflow-hidden rounded-2xl sm:rounded-3xl shadow-md border border-slate-100/90 bg-white hover:shadow-lg transition-shadow duration-300">
                    <img src="{{ \App\Services\PosterService::get('fwa_banner_3') }}"
                         alt="Banner FWA Device XLHOME"
                         class="w-full max-h-[360px] sm:max-h-[400px] object-cover sm:object-contain mx-auto block">
                </div>
            </div>
        @endif

        <div class="fwa-grid">
            {{-- FWA 50 --}}
            <div class="compact-card">
                <div class="compact-left">
                    <div class="compact-badge">FWA SMART</div>
                    <div class="compact-price">Rp 721.500</div>
                    <div class="compact-sub">Bayar 3 bulan dapat 4 bulan</div>
                    <div class="compact-sub">50 Mbps Rp 721.500</div>
                    <div class="compact-sub">Setara dengan 180.365/bulan</div>
                    <div class="compact-sub">Bulan ke-5 dan seterusnya Rp. 222.000</div>
                    <div class="compact-detail">
                        ✔ Praktis tanpa kabel <br>
                        ✔ Cocok rumah kecil <br>
                        ✔ Internet stabil
                    </div>
                    <a href="https://wa.me/6283176405868?text=Halo Admin XLHOME, saya ingin pasang FWA 50 Mbps" class="compact-btn">Pasang Sekarang</a>
                </div>
                <div class="speed-circle">
                    <span class="speed-number">50</span>
                    <span class="speed-text">Mbps</span>
                </div>
            </div>

            {{-- FWA 100 --}}
            <div class="compact-card">
                <div class="compact-left">
                    <div class="compact-badge">FWA FAMILY</div>
                    <div class="compact-price">Rp 876.900</div>
                    <div class="compact-sub">Bayar 3 bulan dapat 4 bulan</div>
                    <div class="compact-sub">100 Mbps Rp 876.900</div>
                    <div class="compact-sub">Setara dengan 219.225/bulan</div>
                    <div class="compact-sub">Bulan ke-5 dan seterusnya Rp. 243.090</div>
                    <div class="compact-detail">
                        ✔ Cocok keluarga aktif <br>
                        ✔ Streaming & gaming <br>
                        ✔ Banyak perangkat
                    </div>
                    <a href="https://wa.me/6283176405868?text=Halo Admin XLHOME, saya ingin pasang FWA 100 Mbps" class="compact-btn">Pasang Sekarang</a>
                </div>
                <div class="speed-circle">
                    <span class="speed-number">100</span>
                    <span class="speed-text">Mbps</span>
                </div>
            </div>
        </div>

    </div>
</section>

@if(\App\Services\PosterService::isVisible('fwa_banner_4'))
    <div class="max-w-5xl mx-auto px-4 sm:px-6 my-10 sm:my-14">
        <div class="w-full overflow-hidden rounded-2xl sm:rounded-3xl shadow-lg border border-slate-100 bg-white hover:shadow-xl transition-shadow duration-300">
            <img src="{{ \App\Services\PosterService::get('fwa_banner_4') }}"
                 alt="Banner Promo FWA XLHOME"
                 class="w-full max-h-[380px] sm:max-h-[440px] object-cover sm:object-contain mx-auto block">
        </div>
    </div>
@endif
