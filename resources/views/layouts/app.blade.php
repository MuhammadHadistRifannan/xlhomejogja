<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>XLHOME — Solusi Internet Rumah & Hiburan</title>
    <meta name="description" content="Nikmati internet unlimited yang lebih kencang. Cek area, lihat promo, dan berlangganan sekarang." />
    @php
        $faviconUrl = \App\Services\PosterService::get('site_favicon')
            ?: \App\Services\PosterService::get('site_logo')
            ?: '/favicon.ico';
    @endphp
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 font-sans pt-16">

    @include('partials.nav')

    @yield('content')

    @include('partials.footer')
    @include('partials.whatsapp-float')

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
