<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session('dir', 'ltr') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>@yield('title', 'Hyper Mazaya')</title>
    @yield('head_extra')

    {{-- Security --}}
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin">
    <meta http-equiv="Permissions-Policy" content="camera=(), microphone=(), geolocation=(), payment=(), usb=()">
    <meta name="robots" content="index, follow, max-image-preview:large">

    {{-- SEO --}}
    <meta name="description" content="@yield('meta_description', 'Hyper Mazaya — Your trusted retail destination. Fresh groceries, dairy, meat, bakery & more. Shop online with delivery across 7 branches.')">
    <meta name="keywords" content="Hyper Mazaya, grocery, fresh food, online shopping, delivery, fruits, vegetables, dairy, meat, bakery, Saudi Arabia">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Hyper Mazaya">
    <meta property="og:title" content="@yield('og_title', 'Hyper Mazaya')">
    <meta property="og:description" content="@yield('og_description', 'Hyper Mazaya — Your trusted retail destination. Fresh groceries, dairy, meat, bakery & more. Shop online with delivery across 7 branches.')">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', url('/images/Icon.png'))">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Hyper Mazaya')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Hyper Mazaya — Your trusted retail destination.')">
    <meta name="twitter:image" content="@yield('twitter_image', url('/images/Icon.png'))">

    {{-- Platform & Device Support --}}
    <meta name="theme-color" content="#1B4332">
    <meta name="color-scheme" content="light">
    <meta name="format-detection" content="telephone=yes, address=yes, email=yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Mazaya">
    <meta name="application-name" content="Hyper Mazaya">
    <meta name="msapplication-TileColor" content="#1B4332">
    <meta name="msapplication-TileImage" content="/images/Icon.png">

    {{-- Icons --}}
    <link rel="icon" type="image/png" href="/images/Icon.png">
    <link rel="apple-touch-icon" href="/images/Icon.png">

    {{-- Preconnect / Performance --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">

    {{-- Styles --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@300;400;500;600;700;800&family=Zain:wght@200;300;400;700;800;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    {{-- Scripts --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Google Sans Flex', 'Zain', sans-serif; color: #2d2d2d; }
        [dir="rtl"] body, [dir="rtl"] { font-family: 'Zain', 'Google Sans Flex', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
        .hero-anim { animation-duration: 0.9s; }
        .hero-bg { transition: background-color 0.8s ease; }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .gradient-overlay {
            background: linear-gradient(135deg, rgba(255,255,255,0.06) 0%, transparent 40%, rgba(255,255,255,0.03) 70%, transparent 100%);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
            pointer-events: none;
        }
        [dir="rtl"] .text-left { text-align: right; }
        [dir="rtl"] .text-right { text-align: left; }
        [dir="rtl"] .float-left { float: right; }
        [dir="rtl"] .float-right { float: left; }
        [dir="rtl"] .border-l { border-left: none; border-right: 1px solid #E8E6E1; }
        [dir="rtl"] .border-r { border-right: none; border-left: 1px solid #E8E6E1; }
        [dir="rtl"] .divide-x > :not([hidden]) ~ :not([hidden]) { --tw-divide-x-reverse: 1; }
        [dir="rtl"] .space-x-reverse > :not([hidden]) ~ :not([hidden]) { --tw-space-x-reverse: 1; }
        [dir="rtl"] .origin-left { transform-origin: right; }
        [dir="rtl"] .origin-right { transform-origin: left; }
        [dir="rtl"] .-translate-x-1\/2 { --tw-translate-x: 50%; }
        [dir="rtl"] .-translate-x-full { --tw-translate-x: 100%; }
        [dir="rtl"] .translate-x-1\/2 { --tw-translate-x: -50%; }
        [dir="rtl"] .translate-x-full { --tw-translate-x: -100%; }
        [dir="rtl"] .-translate-x-0 { --tw-translate-x: 0; }
        [dir="rtl"] .-translate-x-px { --tw-translate-x: 1px; }
        [dir="rtl"] .translate-x-0 { --tw-translate-x: 0; }
        [dir="rtl"] .translate-x-px { --tw-translate-x: -1px; }
        [dir="rtl"] .skew-x-6 { --tw-skew-x: -6deg; }
        [dir="rtl"] .skew-x-12 { --tw-skew-x: -12deg; }
        [dir="rtl"] .-skew-x-6 { --tw-skew-x: 6deg; }
        [dir="rtl"] .-skew-x-12 { --tw-skew-x: 12deg; }
        [dir="rtl"] .inset-x-0 { right: 0; left: 0; }
        [dir="rtl"] .inset-x-auto { right: auto; left: auto; }
        [dir="rtl"] .inset-x-full { right: 100%; left: 100%; }
        [dir="rtl"] [class*=" ml-"] { margin-left: 0; }
        [dir="rtl"] [class*=" mr-"] { margin-right: 0; }
        [dir="rtl"] [class*=" pl-"] { padding-left: 0; }
        [dir="rtl"] [class*=" pr-"] { padding-right: 0; }
        [dir="rtl"] .ml-0 { margin-right: 0; } [dir="rtl"] .ml-0\.5 { margin-right: 0.125rem; } [dir="rtl"] .ml-1 { margin-right: 0.25rem; } [dir="rtl"] .ml-1\.5 { margin-right: 0.375rem; } [dir="rtl"] .ml-2 { margin-right: 0.5rem; } [dir="rtl"] .ml-2\.5 { margin-right: 0.625rem; } [dir="rtl"] .ml-3 { margin-right: 0.75rem; } [dir="rtl"] .ml-3\.5 { margin-right: 0.875rem; } [dir="rtl"] .ml-4 { margin-right: 1rem; } [dir="rtl"] .ml-5 { margin-right: 1.25rem; } [dir="rtl"] .ml-6 { margin-right: 1.5rem; } [dir="rtl"] .ml-7 { margin-right: 1.75rem; } [dir="rtl"] .ml-8 { margin-right: 2rem; } [dir="rtl"] .ml-9 { margin-right: 2.25rem; } [dir="rtl"] .ml-10 { margin-right: 2.5rem; } [dir="rtl"] .ml-11 { margin-right: 2.75rem; } [dir="rtl"] .ml-12 { margin-right: 3rem; } [dir="rtl"] .ml-14 { margin-right: 3.5rem; } [dir="rtl"] .ml-16 { margin-right: 4rem; } [dir="rtl"] .ml-20 { margin-right: 5rem; } [dir="rtl"] .ml-24 { margin-right: 6rem; } [dir="rtl"] .ml-28 { margin-right: 7rem; } [dir="rtl"] .ml-32 { margin-right: 8rem; } [dir="rtl"] .ml-36 { margin-right: 9rem; } [dir="rtl"] .ml-40 { margin-right: 10rem; } [dir="rtl"] .ml-44 { margin-right: 11rem; } [dir="rtl"] .ml-48 { margin-right: 12rem; } [dir="rtl"] .ml-52 { margin-right: 13rem; } [dir="rtl"] .ml-56 { margin-right: 14rem; } [dir="rtl"] .ml-60 { margin-right: 15rem; } [dir="rtl"] .ml-64 { margin-right: 16rem; } [dir="rtl"] .ml-72 { margin-right: 18rem; } [dir="rtl"] .ml-80 { margin-right: 20rem; } [dir="rtl"] .ml-96 { margin-right: 24rem; } [dir="rtl"] .ml-auto { margin-right: auto; } [dir="rtl"] .ml-px { margin-right: 1px; }
        [dir="rtl"] .mr-0 { margin-left: 0; } [dir="rtl"] .mr-0\.5 { margin-left: 0.125rem; } [dir="rtl"] .mr-1 { margin-left: 0.25rem; } [dir="rtl"] .mr-1\.5 { margin-left: 0.375rem; } [dir="rtl"] .mr-2 { margin-left: 0.5rem; } [dir="rtl"] .mr-2\.5 { margin-left: 0.625rem; } [dir="rtl"] .mr-3 { margin-left: 0.75rem; } [dir="rtl"] .mr-3\.5 { margin-left: 0.875rem; } [dir="rtl"] .mr-4 { margin-left: 1rem; } [dir="rtl"] .mr-5 { margin-left: 1.25rem; } [dir="rtl"] .mr-6 { margin-left: 1.5rem; } [dir="rtl"] .mr-7 { margin-left: 1.75rem; } [dir="rtl"] .mr-8 { margin-left: 2rem; } [dir="rtl"] .mr-9 { margin-left: 2.25rem; } [dir="rtl"] .mr-10 { margin-left: 2.5rem; } [dir="rtl"] .mr-11 { margin-left: 2.75rem; } [dir="rtl"] .mr-12 { margin-left: 3rem; } [dir="rtl"] .mr-14 { margin-left: 3.5rem; } [dir="rtl"] .mr-16 { margin-left: 4rem; } [dir="rtl"] .mr-20 { margin-left: 5rem; } [dir="rtl"] .mr-24 { margin-left: 6rem; } [dir="rtl"] .mr-28 { margin-left: 7rem; } [dir="rtl"] .mr-32 { margin-left: 8rem; } [dir="rtl"] .mr-36 { margin-left: 9rem; } [dir="rtl"] .mr-40 { margin-left: 10rem; } [dir="rtl"] .mr-44 { margin-left: 11rem; } [dir="rtl"] .mr-48 { margin-left: 12rem; } [dir="rtl"] .mr-52 { margin-left: 13rem; } [dir="rtl"] .mr-56 { margin-left: 14rem; } [dir="rtl"] .mr-60 { margin-left: 15rem; } [dir="rtl"] .mr-64 { margin-left: 16rem; } [dir="rtl"] .mr-72 { margin-left: 18rem; } [dir="rtl"] .mr-80 { margin-left: 20rem; } [dir="rtl"] .mr-96 { margin-left: 24rem; } [dir="rtl"] .mr-auto { margin-left: auto; } [dir="rtl"] .mr-px { margin-left: 1px; }
        [dir="rtl"] .pl-0 { padding-right: 0; } [dir="rtl"] .pl-0\.5 { padding-right: 0.125rem; } [dir="rtl"] .pl-1 { padding-right: 0.25rem; } [dir="rtl"] .pl-1\.5 { padding-right: 0.375rem; } [dir="rtl"] .pl-2 { padding-right: 0.5rem; } [dir="rtl"] .pl-2\.5 { padding-right: 0.625rem; } [dir="rtl"] .pl-3 { padding-right: 0.75rem; } [dir="rtl"] .pl-3\.5 { padding-right: 0.875rem; } [dir="rtl"] .pl-4 { padding-right: 1rem; } [dir="rtl"] .pl-5 { padding-right: 1.25rem; } [dir="rtl"] .pl-6 { padding-right: 1.5rem; } [dir="rtl"] .pl-7 { padding-right: 1.75rem; } [dir="rtl"] .pl-8 { padding-right: 2rem; } [dir="rtl"] .pl-9 { padding-right: 2.25rem; } [dir="rtl"] .pl-10 { padding-right: 2.5rem; } [dir="rtl"] .pl-11 { padding-right: 2.75rem; } [dir="rtl"] .pl-12 { padding-right: 3rem; } [dir="rtl"] .pl-14 { padding-right: 3.5rem; } [dir="rtl"] .pl-16 { padding-right: 4rem; } [dir="rtl"] .pl-20 { padding-right: 5rem; } [dir="rtl"] .pl-24 { padding-right: 6rem; } [dir="rtl"] .pl-28 { padding-right: 7rem; } [dir="rtl"] .pl-32 { padding-right: 8rem; } [dir="rtl"] .pl-36 { padding-right: 9rem; } [dir="rtl"] .pl-40 { padding-right: 10rem; } [dir="rtl"] .pl-44 { padding-right: 11rem; } [dir="rtl"] .pl-48 { padding-right: 12rem; } [dir="rtl"] .pl-52 { padding-right: 13rem; } [dir="rtl"] .pl-56 { padding-right: 14rem; } [dir="rtl"] .pl-60 { padding-right: 15rem; } [dir="rtl"] .pl-64 { padding-right: 16rem; } [dir="rtl"] .pl-72 { padding-right: 18rem; } [dir="rtl"] .pl-80 { padding-right: 20rem; } [dir="rtl"] .pl-96 { padding-right: 24rem; } [dir="rtl"] .pl-auto { padding-right: auto; } [dir="rtl"] .pl-px { padding-right: 1px; }
        [dir="rtl"] .pr-0 { padding-left: 0; } [dir="rtl"] .pr-0\.5 { padding-left: 0.125rem; } [dir="rtl"] .pr-1 { padding-left: 0.25rem; } [dir="rtl"] .pr-1\.5 { padding-left: 0.375rem; } [dir="rtl"] .pr-2 { padding-left: 0.5rem; } [dir="rtl"] .pr-2\.5 { padding-left: 0.625rem; } [dir="rtl"] .pr-3 { padding-left: 0.75rem; } [dir="rtl"] .pr-3\.5 { padding-left: 0.875rem; } [dir="rtl"] .pr-4 { padding-left: 1rem; } [dir="rtl"] .pr-5 { padding-left: 1.25rem; } [dir="rtl"] .pr-6 { padding-left: 1.5rem; } [dir="rtl"] .pr-7 { padding-left: 1.75rem; } [dir="rtl"] .pr-8 { padding-left: 2rem; } [dir="rtl"] .pr-9 { padding-left: 2.25rem; } [dir="rtl"] .pr-10 { padding-left: 2.5rem; } [dir="rtl"] .pr-11 { padding-left: 2.75rem; } [dir="rtl"] .pr-12 { padding-left: 3rem; } [dir="rtl"] .pr-14 { padding-left: 3.5rem; } [dir="rtl"] .pr-16 { padding-left: 4rem; } [dir="rtl"] .pr-20 { padding-left: 5rem; } [dir="rtl"] .pr-24 { padding-left: 6rem; } [dir="rtl"] .pr-28 { padding-left: 7rem; } [dir="rtl"] .pr-32 { padding-left: 8rem; } [dir="rtl"] .pr-36 { padding-left: 9rem; } [dir="rtl"] .pr-40 { padding-left: 10rem; } [dir="rtl"] .pr-44 { padding-left: 11rem; } [dir="rtl"] .pr-48 { padding-left: 12rem; } [dir="rtl"] .pr-52 { padding-left: 13rem; } [dir="rtl"] .pr-56 { padding-left: 14rem; } [dir="rtl"] .pr-60 { padding-left: 15rem; } [dir="rtl"] .pr-64 { padding-left: 16rem; } [dir="rtl"] .pr-72 { padding-left: 18rem; } [dir="rtl"] .pr-80 { padding-left: 20rem; } [dir="rtl"] .pr-96 { padding-left: 24rem; } [dir="rtl"] .pr-auto { padding-left: auto; } [dir="rtl"] .pr-px { padding-left: 1px; }
        [dir="rtl"] .left-0 { left: auto; right: 0; } [dir="rtl"] .left-0\.5 { left: auto; right: 0.125rem; } [dir="rtl"] .left-1 { left: auto; right: 0.25rem; } [dir="rtl"] .left-1\.5 { left: auto; right: 0.375rem; } [dir="rtl"] .left-2 { left: auto; right: 0.5rem; } [dir="rtl"] .left-2\.5 { left: auto; right: 0.625rem; } [dir="rtl"] .left-3 { left: auto; right: 0.75rem; } [dir="rtl"] .left-3\.5 { left: auto; right: 0.875rem; } [dir="rtl"] .left-4 { left: auto; right: 1rem; } [dir="rtl"] .left-5 { left: auto; right: 1.25rem; } [dir="rtl"] .left-6 { left: auto; right: 1.5rem; } [dir="rtl"] .left-7 { left: auto; right: 1.75rem; } [dir="rtl"] .left-8 { left: auto; right: 2rem; } [dir="rtl"] .left-9 { left: auto; right: 2.25rem; } [dir="rtl"] .left-10 { left: auto; right: 2.5rem; } [dir="rtl"] .left-11 { left: auto; right: 2.75rem; } [dir="rtl"] .left-12 { left: auto; right: 3rem; } [dir="rtl"] .left-14 { left: auto; right: 3.5rem; } [dir="rtl"] .left-16 { left: auto; right: 4rem; } [dir="rtl"] .left-20 { left: auto; right: 5rem; } [dir="rtl"] .left-24 { left: auto; right: 6rem; } [dir="rtl"] .left-28 { left: auto; right: 7rem; } [dir="rtl"] .left-32 { left: auto; right: 8rem; } [dir="rtl"] .left-36 { left: auto; right: 9rem; } [dir="rtl"] .left-40 { left: auto; right: 10rem; } [dir="rtl"] .left-44 { left: auto; right: 11rem; } [dir="rtl"] .left-48 { left: auto; right: 12rem; } [dir="rtl"] .left-52 { left: auto; right: 13rem; } [dir="rtl"] .left-56 { left: auto; right: 14rem; } [dir="rtl"] .left-60 { left: auto; right: 15rem; } [dir="rtl"] .left-64 { left: auto; right: 16rem; } [dir="rtl"] .left-72 { left: auto; right: 18rem; } [dir="rtl"] .left-80 { left: auto; right: 20rem; } [dir="rtl"] .left-96 { left: auto; right: 24rem; } [dir="rtl"] .left-auto { left: auto; right: auto; } [dir="rtl"] .left-px { left: auto; right: 1px; } [dir="rtl"] .left-1\/2 { left: auto; right: 50%; } [dir="rtl"] .left-1\/3 { left: auto; right: 33.333333%; } [dir="rtl"] .left-2\/3 { left: auto; right: 66.666667%; } [dir="rtl"] .left-1\/4 { left: auto; right: 25%; } [dir="rtl"] .left-3\/4 { left: auto; right: 75%; } [dir="rtl"] .left-full { left: auto; right: 100%; }
        [dir="rtl"] .right-0 { right: auto; left: 0; } [dir="rtl"] .right-0\.5 { right: auto; left: 0.125rem; } [dir="rtl"] .right-1 { right: auto; left: 0.25rem; } [dir="rtl"] .right-1\.5 { right: auto; left: 0.375rem; } [dir="rtl"] .right-2 { right: auto; left: 0.5rem; } [dir="rtl"] .right-2\.5 { right: auto; left: 0.625rem; } [dir="rtl"] .right-3 { right: auto; left: 0.75rem; } [dir="rtl"] .right-3\.5 { right: auto; left: 0.875rem; } [dir="rtl"] .right-4 { right: auto; left: 1rem; } [dir="rtl"] .right-5 { right: auto; left: 1.25rem; } [dir="rtl"] .right-6 { right: auto; left: 1.5rem; } [dir="rtl"] .right-7 { right: auto; left: 1.75rem; } [dir="rtl"] .right-8 { right: auto; left: 2rem; } [dir="rtl"] .right-9 { right: auto; left: 2.25rem; } [dir="rtl"] .right-10 { right: auto; left: 2.5rem; } [dir="rtl"] .right-11 { right: auto; left: 2.75rem; } [dir="rtl"] .right-12 { right: auto; left: 3rem; } [dir="rtl"] .right-14 { right: auto; left: 3.5rem; } [dir="rtl"] .right-16 { right: auto; left: 4rem; } [dir="rtl"] .right-20 { right: auto; left: 5rem; } [dir="rtl"] .right-24 { right: auto; left: 6rem; } [dir="rtl"] .right-28 { right: auto; left: 7rem; } [dir="rtl"] .right-32 { right: auto; left: 8rem; } [dir="rtl"] .right-36 { right: auto; left: 9rem; } [dir="rtl"] .right-40 { right: auto; left: 10rem; } [dir="rtl"] .right-44 { right: auto; left: 11rem; } [dir="rtl"] .right-48 { right: auto; left: 12rem; } [dir="rtl"] .right-52 { right: auto; left: 13rem; } [dir="rtl"] .right-56 { right: auto; left: 14rem; } [dir="rtl"] .right-60 { right: auto; left: 15rem; } [dir="rtl"] .right-64 { right: auto; left: 16rem; } [dir="rtl"] .right-72 { right: auto; left: 18rem; } [dir="rtl"] .right-80 { right: auto; left: 20rem; } [dir="rtl"] .right-96 { right: auto; left: 24rem; } [dir="rtl"] .right-auto { right: auto; left: auto; } [dir="rtl"] .right-px { right: auto; left: 1px; } [dir="rtl"] .right-1\/2 { right: auto; left: 50%; } [dir="rtl"] .right-1\/3 { right: auto; left: 33.333333%; } [dir="rtl"] .right-2\/3 { right: auto; left: 66.666667%; } [dir="rtl"] .right-1\/4 { right: auto; left: 25%; } [dir="rtl"] .right-3\/4 { right: auto; left: 75%; } [dir="rtl"] .right-full { right: auto; left: 100%; }
        [dir="rtl"] .-left-0 { left: auto; right: 0; } [dir="rtl"] .-left-0\.5 { left: auto; right: -0.125rem; } [dir="rtl"] .-left-1 { left: auto; right: -0.25rem; } [dir="rtl"] .-left-1\.5 { left: auto; right: -0.375rem; } [dir="rtl"] .-left-2 { left: auto; right: -0.5rem; } [dir="rtl"] .-left-2\.5 { left: auto; right: -0.625rem; } [dir="rtl"] .-left-3 { left: auto; right: -0.75rem; } [dir="rtl"] .-left-3\.5 { left: auto; right: -0.875rem; } [dir="rtl"] .-left-4 { left: auto; right: -1rem; } [dir="rtl"] .-left-5 { left: auto; right: -1.25rem; } [dir="rtl"] .-left-6 { left: auto; right: -1.5rem; } [dir="rtl"] .-left-7 { left: auto; right: -1.75rem; } [dir="rtl"] .-left-8 { left: auto; right: -2rem; } [dir="rtl"] .-left-9 { left: auto; right: -2.25rem; } [dir="rtl"] .-left-10 { left: auto; right: -2.5rem; } [dir="rtl"] .-left-11 { left: auto; right: -2.75rem; } [dir="rtl"] .-left-12 { left: auto; right: -3rem; } [dir="rtl"] .-left-14 { left: auto; right: -3.5rem; } [dir="rtl"] .-left-16 { left: auto; right: -4rem; } [dir="rtl"] .-left-20 { left: auto; right: -5rem; } [dir="rtl"] .-left-24 { left: auto; right: -6rem; } [dir="rtl"] .-left-28 { left: auto; right: -7rem; } [dir="rtl"] .-left-32 { left: auto; right: -8rem; } [dir="rtl"] .-left-36 { left: auto; right: -9rem; } [dir="rtl"] .-left-40 { left: auto; right: -10rem; } [dir="rtl"] .-left-44 { left: auto; right: -11rem; } [dir="rtl"] .-left-48 { left: auto; right: -12rem; } [dir="rtl"] .-left-52 { left: auto; right: -13rem; } [dir="rtl"] .-left-56 { left: auto; right: -14rem; } [dir="rtl"] .-left-60 { left: auto; right: -15rem; } [dir="rtl"] .-left-64 { left: auto; right: -16rem; } [dir="rtl"] .-left-72 { left: auto; right: -18rem; } [dir="rtl"] .-left-80 { left: auto; right: -20rem; } [dir="rtl"] .-left-96 { left: auto; right: -24rem; } [dir="rtl"] .-left-px { left: auto; right: -1px; } [dir="rtl"] .-left-1\/2 { left: auto; right: -50%; } [dir="rtl"] .-left-1\/3 { left: auto; right: -33.333333%; } [dir="rtl"] .-left-2\/3 { left: auto; right: -66.666667%; } [dir="rtl"] .-left-1\/4 { left: auto; right: -25%; } [dir="rtl"] .-left-3\/4 { left: auto; right: -75%; } [dir="rtl"] .-left-full { left: auto; right: -100%; }
        [dir="rtl"] .-right-0 { right: auto; left: 0; } [dir="rtl"] .-right-0\.5 { right: auto; left: -0.125rem; } [dir="rtl"] .-right-1 { right: auto; left: -0.25rem; } [dir="rtl"] .-right-1\.5 { right: auto; left: -0.375rem; } [dir="rtl"] .-right-2 { right: auto; left: -0.5rem; } [dir="rtl"] .-right-2\.5 { right: auto; left: -0.625rem; } [dir="rtl"] .-right-3 { right: auto; left: -0.75rem; } [dir="rtl"] .-right-3\.5 { right: auto; left: -0.875rem; } [dir="rtl"] .-right-4 { right: auto; left: -1rem; } [dir="rtl"] .-right-5 { right: auto; left: -1.25rem; } [dir="rtl"] .-right-6 { right: auto; left: -1.5rem; } [dir="rtl"] .-right-7 { right: auto; left: -1.75rem; } [dir="rtl"] .-right-8 { right: auto; left: -2rem; } [dir="rtl"] .-right-9 { right: auto; left: -2.25rem; } [dir="rtl"] .-right-10 { right: auto; left: -2.5rem; } [dir="rtl"] .-right-11 { right: auto; left: -2.75rem; } [dir="rtl"] .-right-12 { right: auto; left: -3rem; } [dir="rtl"] .-right-14 { right: auto; left: -3.5rem; } [dir="rtl"] .-right-16 { right: auto; left: -4rem; } [dir="rtl"] .-right-20 { right: auto; left: -5rem; } [dir="rtl"] .-right-24 { right: auto; left: -6rem; } [dir="rtl"] .-right-28 { right: auto; left: -7rem; } [dir="rtl"] .-right-32 { right: auto; left: -8rem; } [dir="rtl"] .-right-36 { right: auto; left: -9rem; } [dir="rtl"] .-right-40 { right: auto; left: -10rem; } [dir="rtl"] .-right-44 { right: auto; left: -11rem; } [dir="rtl"] .-right-48 { right: auto; left: -12rem; } [dir="rtl"] .-right-52 { right: auto; left: -13rem; } [dir="rtl"] .-right-56 { right: auto; left: -14rem; } [dir="rtl"] .-right-60 { right: auto; left: -15rem; } [dir="rtl"] .-right-64 { right: auto; left: -16rem; } [dir="rtl"] .-right-72 { right: auto; left: -18rem; } [dir="rtl"] .-right-80 { right: auto; left: -20rem; } [dir="rtl"] .-right-96 { right: auto; left: -24rem; } [dir="rtl"] .-right-px { right: auto; left: -1px; } [dir="rtl"] .-right-1\/2 { right: auto; left: -50%; } [dir="rtl"] .-right-1\/3 { right: auto; left: -33.333333%; } [dir="rtl"] .-right-2\/3 { right: auto; left: -66.666667%; } [dir="rtl"] .-right-1\/4 { right: auto; left: -25%; } [dir="rtl"] .-right-3\/4 { right: auto; left: -75%; } [dir="rtl"] .-right-full { right: auto; left: -100%; }
    </style>
    <script>window.CURRENCY = '{{ __("currency.sar") }}'; window.EACH = '{{ __("cart.each") }}';</script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="bg-white antialiased" x-data="{ cartCount: 0, shipTo: 'Downtown, Cairo', address: { street: '12 El Tahrir St', area: 'Downtown', city: 'Cairo', landmark: 'Near Tahrir Square' }, splash: false, ready: false, addrModal: false, newAddr: { label: '', full: '' }, marker: null, map: null,             initAddrMap() { this.$nextTick(() => { const el = document.getElementById('addr-map'); if (!el) return; if (this.map) this.map.remove(); this.map = L.map(el, { zoomControl: true }).setView([30.0444, 31.2357], 12); L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(this.map); this.marker = L.marker([30.0444, 31.2357], { draggable: true }).addTo(this.map); this.marker.on('dragend', e => { const p = e.target.getLatLng(); this.reverseAddr(p.lat, p.lng); }); this.map.on('click', e => { this.marker.setLatLng(e.latlng); this.reverseAddr(e.latlng.lat, e.latlng.lng); }); setTimeout(() => this.map.invalidateSize(), 300); }); }, reverseAddr(lat, lng) { fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`).then(r => r.json()).then(d => { if (d && d.display_name) this.newAddr.full = d.display_name.split(',').slice(0, 4).join(','); }).catch(() => {}); }, saveAddr() { if (!this.newAddr.label || !this.newAddr.full) return; const parts = this.newAddr.full.split(','); this.address = { street: parts[0]?.trim() || '', area: parts[1]?.trim() || '', city: parts[2]?.trim() || 'Cairo', landmark: '' }; this.shipTo = this.newAddr.label + (parts[1] ? ', ' + parts[1].trim() : ''); this.addrModal = false; this.newAddr = { label: '', full: '' }; if (this.map) { this.map.remove(); this.map = null; } }, cancelAddr() { this.addrModal = false; this.newAddr = { label: '', full: '' }; if (this.map) { this.map.remove(); this.map = null; } } }" x-init="if (!sessionStorage.getItem('_fresh')) { splash = true; setTimeout(() => { splash = false; setTimeout(() => { ready = true; }, 300); }, 1000); } else { setTimeout(() => { ready = true; }, 300); } sessionStorage.removeItem('_fresh')">

    {{-- Green splash: first visit or refresh --}}
    <div x-show="splash" x-cloak class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-[#1B4332]">
        <img src="/images/Horizontal-Logo-Light.png" alt="Mazaya" class="h-20 w-auto mb-10 animate__animated animate__fadeInUp">
        <div class="flex gap-1.5">
            <span class="w-2 h-2 bg-[#E08520] rounded-full animate__animated animate__fadeInDown" style="animation-delay: 0s"></span>
            <span class="w-2 h-2 bg-[#E08520] rounded-full animate__animated animate__fadeInDown" style="animation-delay: 0.15s"></span>
            <span class="w-2 h-2 bg-[#E08520] rounded-full animate__animated animate__fadeInDown" style="animation-delay: 0.3s"></span>
        </div>
    </div>

    {{-- White preloader removed; skeleton handles page transitions --}}

    {{-- Top Bar --}}
    <div class="bg-[#1B4332] text-white text-xs py-1.5">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
            <span class="text-white/70">{{ __("header.topbar.help") }}</span>
            <div class="flex items-center gap-4">
                <span class="text-white/70">marketing@mazayahyper.com</span>
                <span class="w-px h-3 bg-white/15"></span>
                <span class="text-white/70">+966572218728</span>
                <span class="w-px h-3 bg-white/15"></span>
                <a href="#" class="text-white/70 hover:text-white">{{ __("header.topbar.support") }}</a>
            </div>
        </div>
    </div>

    {{-- Header --}}
    <header class="bg-[#1B4332] sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex items-center">
                {{-- Left: Logo + Ship To --}}
                <div class="flex items-center gap-4 shrink-0">
                    <a href="{{ locale_url('') }}" class="flex items-center shrink-0">
                        <img src="/images/Horizontal-Logo-Light.png" alt="Mazaya" class="h-8 md:h-9 w-auto">
                    </a>
                    <div x-data="{ addrOpen: false }" class="relative">
                        <button @click="addrOpen = !addrOpen" class="flex items-center gap-1.5 text-xs border-r border-white/15 pr-4 hover:opacity-80 transition">
                            <svg class="w-4 h-4 text-[#E08520]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <div class="text-left">
                                <span class="text-white/60 block leading-tight">{{ __("header.deliver_to") }}</span>
                                <span class="text-white font-medium block leading-tight" x-text="shipTo">Downtown, Cairo</span>
                            </div>
                        </button>
                        <div x-show="addrOpen" @click.away="addrOpen = false" x-cloak class="absolute top-full left-0 mt-2 w-64 bg-white border border-[#E8E6E1] shadow-lg z-50 p-4">
                            <p class="text-xs font-semibold text-[#1A1A1A] mb-2">{{ __("header.delivering_to") }}</p>
                            <p class="text-xs text-[#6B7280] mb-3 leading-relaxed">
                                <span x-text="address.street"></span>, <span x-text="address.area"></span><br>
                                <span x-text="address.city"></span>
                            </p>
                            <a href="{{ locale_url('account?tab=addresses') }}" @click="addrOpen = false" class="block w-full py-2 text-xs font-medium text-center text-white bg-[#1B4332] hover:bg-[#143A2A] transition rounded-lg">{{ __("header.manage_address") }}</a>
                        </div>
                    </div>
                </div>

                {{-- Center: Search --}}
                <div class="flex-1 flex justify-center">
                    <div class="w-full max-w-2xl relative" x-data="{ query: '', show: false, loc: '{{ session('locale', 'en') }}', suggestions: ['Fresh Spinach', 'Cheddar Cheese', 'Chicken Breast', 'Red Apples', 'Banana', 'Fresh Milk', 'Eggs', 'Butter', 'Yogurt', 'Tomatoes', 'Cucumber', 'Oranges'], go() { if (this.query.trim()) window.location='{{ request()->getBaseUrl() }}/' + this.loc + '/listing?q=' + encodeURIComponent(this.query.trim()); }, enter(e) { if (e.key === 'Enter') this.go(); } }">
                        <div class="flex items-center bg-white/15 border border-white/10 transition">
                            <div class="relative shrink-0" x-data="{ open: false, cat: 'All Categories' }">
                                <button @click="open = !open" class="flex items-center gap-1 px-3 py-2.5 text-sm text-white/80 whitespace-nowrap hover:text-[#95D5B2] transition min-w-[110px]">
                                    <span x-text="cat">{{ __("header.all_categories") }}</span>
                                    <svg class="w-3 h-3 mt-0.5" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak class="absolute top-full left-0 mt-1 w-44 bg-white border border-[#E8E6E1] shadow-lg z-50">
                                    @php $catOptions = [__('header.all_categories'), __('nav.fruits_vegetables'), __('nav.dairy_eggs'), __('nav.meat_poultry'), __('nav.bakery'), __('nav.beverages'), __('nav.household'), __('nav.personal_care')]; @endphp
                                    <template x-for="c in @js($catOptions)" :key="c">
                                        <button @click="cat = c; open = false" class="w-full text-left px-3 py-2 text-xs hover:bg-[#F5F5F4] transition" x-text="c"></button>
                                    </template>
                                </div>
                            </div>
                            <input type="text" placeholder="{{ __("header.search_placeholder") }}" x-model="query" @keydown="enter($event)" @focus="show = true" @click.away="show = false" class="flex-1 px-3 py-2.5 text-sm bg-transparent border-0 focus:outline-none focus:ring-0 text-white placeholder-white/50">
                            <button @click="go()" class="px-4 py-2.5 bg-[#E08520] text-white text-sm font-medium hover:bg-[#C77018] transition flex items-center gap-1.5 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <span class="hidden sm:inline">{{ __("header.search_btn") }}</span>
                            </button>
                        </div>
                        {{-- Suggestions --}}
                        <div x-show="show && query.length > 0" x-cloak class="absolute top-full left-0 right-0 mt-1 bg-white border border-[#E8E6E1] shadow-lg z-50 max-h-64 overflow-y-auto">
                            <template x-for="s in suggestions.filter(x => x.toLowerCase().includes(query.toLowerCase()))" :key="s">
                                <a :href="'/' + loc + '/listing?q=' + encodeURIComponent(s)" class="flex items-center gap-2 px-3 py-2.5 text-sm text-[#6B7280] hover:bg-[#F5F5F4] hover:text-[#1B4332] transition" x-text="s"></a>
                            </template>
                            <p x-show="suggestions.filter(x => x.toLowerCase().includes(query.toLowerCase())).length === 0" class="px-3 py-2.5 text-sm text-[#9CA3AF]">No results found</p>
                        </div>
                    </div>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-4 shrink-0 pl-3">
                    {{-- Language Toggle --}}
                    @php
                        $currentPath = request()->path();
                        $localePrefix = session('locale', 'en');
                        // Strip locale prefix from path for switching
                        $pathWithoutLocale = preg_replace('/^(en|ar)\//', '', $currentPath);
                        if ($pathWithoutLocale === $currentPath) {
                            $pathWithoutLocale = '';
                        }
                        $enUrl = url('/en/' . $pathWithoutLocale);
                        $arUrl = url('/ar/' . $pathWithoutLocale);
                    @endphp
                    <div x-data="{ langOpen: false }" class="relative">
                        <button @click="langOpen = !langOpen" class="flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                            @if($localePrefix === 'en')
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 60 30"><rect width="60" height="30" fill="#012169"/><rect x="28" width="4" height="30" fill="#FFF"/><rect y="13" width="60" height="4" fill="#FFF"/><rect x="28" y="2" width="4" height="26" fill="#C8102E"/><rect y="14" width="60" height="2" fill="#C8102E"/><polygon points="0,0 15,0 30,15 30,0" fill="#FFF"/><polygon points="0,30 15,30 30,15 30,30" fill="#FFF"/><polygon points="60,0 45,0 30,15 30,0" fill="#FFF"/><polygon points="60,30 45,30 30,15 30,30" fill="#FFF"/><polygon points="0,0 15,0 30,15" fill="#C8102E"/><polygon points="0,30 15,30 30,15" fill="#C8102E"/><polygon points="60,0 45,0 30,15" fill="#C8102E"/><polygon points="60,30 45,30 30,15" fill="#C8102E"/></svg>
                            @else
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 60 30"><path fill="#006C35" d="M0 0v30h60V0z"/><text x="30" y="18" text-anchor="middle" font-size="7" font-family="system-ui,sans-serif" fill="#FFF" font-weight="bold">لا إله إلا الله</text><text x="30" y="26" text-anchor="middle" font-size="6" font-family="system-ui,sans-serif" fill="#FFF">محمد رسول الله</text></svg>
                            @endif
                            <span class="font-medium hidden lg:block">{{ strtoupper($localePrefix) }}</span>
                            <svg class="w-3 h-3" :class="langOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="langOpen" @click.away="langOpen = false" x-cloak class="absolute top-full right-0 mt-1 w-36 bg-white border border-[#E8E6E1] shadow-lg z-50">
                            <a href="{{ $enUrl }}" class="w-full text-left px-3 py-2 text-sm hover:bg-[#F5F5F4] transition flex items-center gap-2 {{ $localePrefix === 'en' ? 'text-[#1B4332] font-semibold' : 'text-[#6B7280]' }}">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 60 30"><rect width="60" height="30" fill="#012169"/><rect x="28" width="4" height="30" fill="#FFF"/><rect y="13" width="60" height="4" fill="#FFF"/><rect x="28" y="2" width="4" height="26" fill="#C8102E"/><rect y="14" width="60" height="2" fill="#C8102E"/><polygon points="0,0 15,0 30,15 30,0" fill="#FFF"/><polygon points="0,30 15,30 30,15 30,30" fill="#FFF"/><polygon points="60,0 45,0 30,15 30,0" fill="#FFF"/><polygon points="60,30 45,30 30,15 30,30" fill="#FFF"/><polygon points="0,0 15,0 30,15" fill="#C8102E"/><polygon points="0,30 15,30 30,15" fill="#C8102E"/><polygon points="60,0 45,0 30,15" fill="#C8102E"/><polygon points="60,30 45,30 30,15" fill="#C8102E"/></svg>
                                {{ __("header.language.en") }}
                            </a>
                            <a href="{{ $arUrl }}" class="w-full text-left px-3 py-2 text-sm hover:bg-[#F5F5F4] transition flex items-center gap-2 {{ $localePrefix === 'ar' ? 'text-[#1B4332] font-semibold' : 'text-[#6B7280]' }}">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 60 30"><path fill="#006C35" d="M0 0v30h60V0z"/><text x="30" y="20" text-anchor="middle" font-size="10" font-family="system-ui,sans-serif" fill="#FFF" font-weight="bold">لا إله إلا الله</text><text x="30" y="28" text-anchor="middle" font-size="8" font-family="system-ui,sans-serif" fill="#FFF">محمد رسول الله</text></svg>
                                {{ __("header.language.ar") }}
                            </a>
                        </div>
                    </div>
                    <span class="w-px h-4 bg-white/15"></span>
                    <button class="flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="hidden lg:block">{{ __("header.account") }}</span>
                    </button>
                    <button class="flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        <span class="hidden lg:block">{{ __("header.wishlist") }}</span>
                    </button>
                    <a href="{{ locale_url('cart') }}" class="relative flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        <span x-text="cartCount" class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 bg-[#E08520] text-white text-xs flex items-center justify-center font-medium">0</span>
                        <span class="hidden lg:block">{{ __("header.cart") }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 0" :class="scrolled && 'icons-hidden'" class="border-t border-[#E8E6E1] bg-white">
            <div class="max-w-7xl mx-auto px-4 flex items-center gap-0 overflow-x-auto scrollbar-hide">
                <a href="{{ locale_url('listing') }}" class="nav-link active">
                    <span class="nav-icon text-[#40916C]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg></span>
                    <span>{{ __("nav.all_categories") }}</span>
                </a>
                @php $navCategories = allCategories(); @endphp
                @foreach($navCategories as $nc)
                <a href="{{ locale_url('listing?category=' . $nc['slug']) }}" class="nav-link">
                    <span class="nav-icon text-[#40916C]">{!! categoryIcon($nc['icon']) !!}</span>
                    <span>{{ $nc['name'] }}</span>
                </a>
                @endforeach
                <a href="{{ locale_url('listing') }}" class="nav-link ml-auto">
                    <span class="nav-icon text-[#E08520]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg></span>
                    <span class="text-[#E08520]">{{ __("nav.offers") }}</span>
                </a>
            </div>
        </nav>
    </header>

    <main>
        {{-- Skeleton loading effect --}}
        <div x-show="!ready" x-cloak class="max-w-7xl mx-auto px-4 py-8 animate-pulse">
            <div class="flex gap-4 mb-8">
                <div class="flex-1">
                    <div class="h-[340px] bg-[#E8E6E1]"></div>
                </div>
                <div class="hidden md:flex gap-4 shrink-0">
                    <div class="flex flex-col gap-4 w-56">
                        <div class="h-[158px] bg-[#E8E6E1]"></div>
                        <div class="h-[158px] bg-[#E8E6E1]"></div>
                    </div>
                    <div class="flex flex-col gap-4 w-56">
                        <div class="h-[158px] bg-[#E8E6E1]"></div>
                        <div class="h-[158px] bg-[#E8E6E1]"></div>
                    </div>
                </div>
            </div>
            <div class="flex gap-4 mb-8 overflow-hidden">
                @for($i = 0; $i < 6; $i++)
                <div class="w-52 shrink-0">
                    <div class="aspect-[4/3] bg-[#E8E6E1] mb-2"></div>
                    <div class="h-3 bg-[#E8E6E1] mb-1.5 w-3/4"></div>
                    <div class="h-3 bg-[#E8E6E1] w-1/2"></div>
                </div>
                @endfor
            </div>
            <div class="flex gap-4 overflow-hidden">
                @for($i = 0; $i < 6; $i++)
                <div class="w-52 shrink-0">
                    <div class="aspect-[4/3] bg-[#E8E6E1] mb-2"></div>
                    <div class="h-3 bg-[#E8E6E1] mb-1.5 w-3/4"></div>
                    <div class="h-3 bg-[#E8E6E1] w-1/2"></div>
                </div>
                @endfor
            </div>
        </div>
        <div x-show="ready" x-cloak>
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-[#1A1A1A] text-[#9CA3AF] mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <div class="mb-4">
                        <img src="/images/Horizontal-Logo-Light.png" alt="Mazaya" class="h-8 w-auto">
                    </div>
                    <p class="text-sm leading-relaxed text-[#9CA3AF]">{{ __("footer.description") }}</p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">{{ __("footer.quick_links") }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-[#40916C] transition">About Us</a></li>
                        <li><a href="#" class="hover:text-[#40916C] transition">Our Branches</a></li>
                        <li><a href="#" class="hover:text-[#40916C] transition">Careers</a></li>
                        <li><a href="#" class="hover:text-[#40916C] transition">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">{{ __("footer.customer_service") }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-[#40916C] transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-[#40916C] transition">Returns & Refunds</a></li>
                        <li><a href="#" class="hover:text-[#40916C] transition">Delivery Info</a></li>
                        <li><a href="#" class="hover:text-[#40916C] transition">Terms of Service</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">Download App</h4>
                    <p class="text-sm text-[#9CA3AF] mb-3">Shop on the go with our mobile app</p>
                    <div class="space-y-2">
                        <span class="flex items-center gap-2 px-3 py-2 bg-white/5 text-xs hover:bg-white/10 transition cursor-pointer">Google Play</span>
                        <span class="flex items-center gap-2 px-3 py-2 bg-white/5 text-xs hover:bg-white/10 transition cursor-pointer">App Store</span>
                    </div>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-stone-800 text-xs text-center text-[#6B7280]">
                &copy; {{ date('Y') }} Hyper Mazaya. {{ __("footer.rights") }}
            </div>
        </div>
    </footer>

    <style>
        .nav-link { display: inline-flex; flex-direction: column; align-items: center; padding: 0.5rem 1rem; font-size: 0.875rem; color: #1B4332; white-space: nowrap; transition: all 0.2s; }
        .nav-link:hover { color: #1B4332; background: linear-gradient(to bottom, #D4EDDA, #fff); }
        .nav-link.active { color: #1B4332; font-weight: 600; }
        .nav-icon { display: block; }
        .icons-hidden .nav-icon { display: none; }
        .section-title { font-size: 1.25rem; font-weight: 700; color: #1A1A1A; }
        .section-link { font-size: 0.875rem; font-weight: 500; color: #40916C; transition: color 0.2s; }
        .section-link:hover { color: #1B4332; }
    </style>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('click', function(e) {
            var el = e.target.closest('a');
            if (el && el.hostname === window.location.hostname && el.target !== '_blank' && !el.hasAttribute('download')) {
                sessionStorage.setItem('_fresh', '1');
            }
        });
    </script>
</body>
</html>
