<!DOCTYPE html>
@php $searchSuggestions = array_values(array_column(allProducts(10), 'name')); @endphp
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
        .product-image-bg { background: linear-gradient(90deg, #FCFBF8 0%, #FFFFFF 50%, #FCFBF8 100%); }
        [x-cloak] { display: none !important; }
        .hero-anim { animation-duration: 0.9s; }
        .hero-bg { transition: background-color 0.8s ease; }
        [dir="rtl"] .text-left { text-align: right; }
        [dir="rtl"] .text-right { text-align: left; }
        [dir="rtl"] .float-left { float: right; }
        [dir="rtl"] .float-right { float: left; }
        [dir="rtl"] .border-l { border-left: none; border-right: 1px solid #E8E6E1; }
        [dir="rtl"] .border-r { border-right: none; border-left: 1px solid #E8E6E1; }
        [dir="rtl"] .border-r-0 { border-left-width: 0; border-right-width: 1px; }
        [dir="rtl"] .rounded-l-full { border-radius: 9999px; border-top-left-radius: 0; border-bottom-left-radius: 0; }
        [dir="rtl"] .rounded-r-full { border-radius: 9999px; border-top-right-radius: 0; border-bottom-right-radius: 0; }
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
    <script>window.CURRENCY = '{{ __("currency.sar") }}'; window.EACH = '{{ __("cart.each") }}'; window.IS_HOME = {{ request()->routeIs('home') ? 'true' : 'false' }}; window.LOCALE = '{{ session('locale', 'en') }}';</script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="bg-white antialiased" x-data="{ cartCount: @json(cartCount()), wishlistCount: @json(wishlistCount()), shipTo: '', currentAddr: (localStorage.getItem('_currentAddr') || ''), address: { street: '', area: '', city: '' }, splash: false, ready: false, mobMenu: false, top: false, loggedIn: false, user: null, savedAddress: null, addrSaved: false, profModal: false, initAuth() { fetch('{{ route("auth.check") }}').then(r => r.json()).then(d => { if (d.authenticated) { this.loggedIn = true; this.user = d.user; sessionStorage.setItem('_loggedIn', '1'); this.loadAddress(); } else { sessionStorage.removeItem('_loggedIn'); } }).catch(() => {}); }, loadAddress() { fetch('{{ route("addresses.index") }}?default=1').then(r => r.json()).then(d => { if (d.success && d.address) { this.savedAddress = d.address; this.shipTo = d.address.label + (d.address.address_line1 ? ', ' + d.address.address_line1.split(',').slice(0,1).join('') : ''); this.address = { street: d.address.address_line1 || '', area: '', city: d.address.city || '' }; this.addrSaved = true; this.checkProfile(); } else { this.addrSaved = false; this.checkProfile(); } }).catch(() => { this.checkProfile(); }); },    checkProfile() { if (!this.loggedIn || !this.user) return; if (this.user.name && this.user.email) return; const dismissed = localStorage.getItem('_profDismissed'); const oneDay = 24 * 60 * 60 * 1000; if (dismissed && Date.now() - parseInt(dismissed) < oneDay) return; this.profModal = true; }, dismissProfile() { this.profModal = false; localStorage.setItem('_profDismissed', Date.now()); }, doLogout() { localStorage.removeItem('_addrDismissed'); localStorage.removeItem('_profDismissed'); fetch('{{ route("logout") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } }).then(() => { this.loggedIn = false; this.user = null; sessionStorage.removeItem('_loggedIn'); window.location.href = '{{ locale_url("") }}'; }).catch(() => { this.loggedIn = false; this.user = null; sessionStorage.removeItem('_loggedIn'); window.location.href = '{{ locale_url("") }}'; }); } }" x-init="initAuth(); window.addEventListener('profile-updated', function(){var e=document.querySelector('[x-data]');if(e&&e.__x)e.__x.$data.initAuth();}); if (window.IS_HOME && !sessionStorage.getItem('_fresh')) { splash = true; setTimeout(() => { splash = false; setTimeout(() => { ready = true; }, 300); }, 1000); } else { setTimeout(() => { ready = true; }, 300); } sessionStorage.removeItem('_fresh')" @cart:update.window="cartCount = $event.detail" @wishlist:update.window="wishlistCount = $event.detail" @scroll.window="top = window.scrollY > 400">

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
    @if(!isset($hideTopbar) || !$hideTopbar)
    <div class="bg-[#1B4332] text-xs py-1.5">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
            <a href="tel:+966572218728" dir="ltr" class="text-[#95D5B2] hover:text-white">+966572218728</a>
            <a href="{{ locale_url('help-center') }}" class="text-[#95D5B2] hover:text-white">{{ __("header.topbar.support") }}</a>
        </div>
    </div>
    @endif

    {{-- White Header (auth pages) --}}
    @if(isset($whiteHeader) && $whiteHeader)
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-14">
            <div class="flex items-center gap-3 sm:gap-5 text-sm">
                <span class="flex items-center gap-1.5 text-[#6B7280]" dir="ltr">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span class="hidden sm:inline">+966572218728</span>
                </span>
                <a href="mailto:marketing@mazayahyper.com" class="flex items-center gap-1.5 text-[#6B7280] hover:text-[#1B4332] transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span class="hidden sm:inline">marketing@mazayahyper.com</span>
                </a>
            </div>
            <div class="flex items-center gap-3 sm:gap-5 text-sm">
                <a href="{{ locale_url('help-center') }}" class="flex items-center gap-1.5 text-[#6B7280] hover:text-[#1B4332] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="hidden sm:inline">{{ __("header.topbar.support") }}</span>
                </a>
                @php
                    $currentPath = request()->path();
                    $localePrefix = session('locale', 'en');
                    $pathWithoutLocale = preg_replace('/^(en|ar)\//', '', $currentPath);
                    if ($pathWithoutLocale === $currentPath) { $pathWithoutLocale = ''; }
                    $enUrl = url('/en/' . $pathWithoutLocale);
                    $arUrl = url('/ar/' . $pathWithoutLocale);
                @endphp
                <div x-data="{ langOpen: false }" class="relative">
                    <button @click="langOpen = !langOpen" class="flex items-center gap-1.5 text-sm text-[#6B7280] hover:text-[#1B4332] transition">
                        @if($localePrefix === 'en')
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 60 30"><rect width="60" height="30" fill="#012169"/><rect x="28" width="4" height="30" fill="#FFF"/><rect y="13" width="60" height="4" fill="#FFF"/><rect x="28" y="2" width="4" height="26" fill="#C8102E"/><rect y="14" width="60" height="2" fill="#C8102E"/><polygon points="0,0 15,0 30,15 30,0" fill="#FFF"/><polygon points="0,30 15,30 30,15 30,30" fill="#FFF"/><polygon points="60,0 45,0 30,15 30,0" fill="#FFF"/><polygon points="60,30 45,30 30,15 30,30" fill="#FFF"/><polygon points="0,0 15,0 30,15" fill="#C8102E"/><polygon points="0,30 15,30 30,15" fill="#C8102E"/><polygon points="60,0 45,0 30,15" fill="#C8102E"/><polygon points="60,30 45,30 30,15" fill="#C8102E"/></svg>
                        @else
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 60 30"><path fill="#006C35" d="M0 0v30h60V0z"/><text x="30" y="18" text-anchor="middle" font-size="7" font-family="system-ui,sans-serif" fill="#FFF" font-weight="bold">لا إله إلا الله</text><text x="30" y="26" text-anchor="middle" font-size="6" font-family="system-ui,sans-serif" fill="#FFF">محمد رسول الله</text></svg>
                        @endif
                        <span class="font-medium hidden lg:block">{{ strtoupper($localePrefix) }}</span>
                        <svg class="w-3 h-3" :class="langOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="langOpen" @click.away="langOpen = false" x-cloak class="absolute top-full right-0 mt-1 w-36 bg-white border border-[#E8E6E1] shadow-lg z-50 rounded-lg overflow-hidden">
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
            </div>
        </div>
    </div>
    @endif

    @php
        $currentPath = request()->path();
        $localePrefix = session('locale', 'en');
        $pathWithoutLocale = preg_replace('/^(en|ar)\//', '', $currentPath);
        if ($pathWithoutLocale === $currentPath) { $pathWithoutLocale = ''; }
        $enUrl = url('/en/' . $pathWithoutLocale);
        $arUrl = url('/ar/' . $pathWithoutLocale);
    @endphp

    {{-- Dark Header --}}
    @if(!isset($hideHeader) || !$hideHeader)
    <header class="bg-[#1B4332] sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto">
            {{-- Row 1: Logo, Address (desktop), Actions --}}
            <div class="flex items-center px-4" style="padding-top: 12px; padding-bottom: 12px;">
                {{-- Left --}}
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ locale_url('') }}" class="flex items-center shrink-0">
                        <img src="/images/Horizontal-Logo-Light.png" alt="Mazaya" class="h-9 w-auto">
                    </a>
                    <div x-data="{ addrOpen: false }" class="relative hidden md:block">
                        <button @click="addrOpen = !addrOpen" class="flex items-center gap-1.5 text-xs hover:opacity-80 transition">
                            <svg class="w-4 h-4 text-[#E08520]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <div class="text-left">
                                <span class="text-white/60 block leading-tight">{{ __("header.deliver_to") }}</span>
                                <span class="text-white font-medium block leading-tight truncate max-w-[180px]" x-text="shipTo || currentAddr || '{{ __("header.add_address") }}'">{{ __("header.add_address") }}</span>
                            </div>
                        </button>
                        <div x-show="addrOpen" @click.away="addrOpen = false" x-cloak class="absolute top-full left-0 mt-2 w-64 bg-white border border-[#E8E6E1] shadow-lg z-50 p-4 rounded-lg">
                            <template x-if="addrSaved && savedAddress">
                                <div>
                                    <p class="text-xs font-semibold text-[#1A1A1A] mb-2">{{ __("header.delivering_to") }}</p>
                                    <p class="text-xs text-[#6B7280] mb-3 leading-relaxed" x-text="savedAddress.address_line1 + (savedAddress.city ? ', ' + savedAddress.city : '')"></p>
                                </div>
                            </template>
                            <template x-if="!addrSaved">
                                <p class="text-xs text-[#6B7280] mb-3">{{ __("header.no_address") }}</p>
                            </template>
                            <a href="{{ locale_url('account?tab=addresses') }}" @click="addrOpen = false" class="block w-full py-2 text-xs font-medium text-center text-white bg-[#1B4332] hover:bg-[#143A2A] transition rounded-lg">{{ __("header.manage_address") }}</a>
                        </div>
                    </div>
                </div>

                {{-- Center: Search (desktop) --}}
                <div class="flex-1 flex justify-center hidden md:flex">
                    <div class="w-full max-w-lg relative" x-data="{ query: '', show: false, loc: '{{ session('locale', 'en') }}', base: '{{ request()->getBaseUrl() }}', suggestions: @js($searchSuggestions), timer: null, searching: false, open: false, cat: { slug: '', name: @js(__('header.all_categories')) }, go() { const base = this.base + '/' + this.loc + '/listing'; const p = new URLSearchParams(); if (this.cat.slug) p.set('category', this.cat.slug); if (this.query.trim()) p.set('q', this.query.trim()); const qs = p.toString(); window.location = base + (qs ? '?' + qs : ''); }, enter(e) { if (e.key === 'Enter') this.go(); }, onInput() { clearTimeout(this.timer); const q = this.query.trim(); this.show = q.length > 0; if (!q) { this.suggestions = @js($searchSuggestions); this.searching = false; return; } this.searching = true; this.timer = setTimeout(async () => { try { const u = this.base + '/' + this.loc + '/search/suggestions?q=' + encodeURIComponent(q) + (this.cat.slug ? '&category=' + encodeURIComponent(this.cat.slug) : ''); const res = await fetch(u, { headers: { 'Accept': 'application/json' } }); if (!res.ok) throw 0; const data = await res.json(); if (this.query.trim() === q) this.suggestions = data; } catch (e) {} if (this.query.trim() === q) this.searching = false; }, 250); } }">
                        <div class="flex items-center transition">
                            <div class="flex items-center flex-1 bg-white border border-[#E8E6E1] rounded-l-full overflow-hidden border-r-0">
                                <div class="relative shrink-0">
                                    <button @click="open = !open" class="flex items-center gap-1 px-3 py-2 text-sm text-[#6B7280] whitespace-nowrap hover:text-[#1B4332] transition min-w-[110px]">
                                        <span x-text="cat.name">{{ __("header.all_categories") }}</span>
                                        <svg class="w-3 h-3 mt-0.5" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </div>
                                <input type="text" placeholder="{{ __("header.search_placeholder") }}" x-model="query" @keydown="enter($event)" @input="onInput()" @focus="show = true" @click.away="show = false" class="flex-1 px-3 py-2 text-sm bg-transparent border-0 focus:outline-none focus:ring-0 text-[#1A1A1A] placeholder-[#9CA3AF]">
                            </div>
                            <button @click="go()" class="flex items-center px-4 py-2 bg-[#40916C] text-white text-sm font-medium hover:bg-[#2D6A4F] transition shrink-0 border border-[#40916C] rounded-r-full">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <span class="hidden sm:inline">{{ __("header.search_btn") }}</span>
                            </button>
                        </div>
                        {{-- Category dropdown (outside overflow-hidden so it is not clipped) --}}
                        @php $catOptions = collect(allCategories())->map(fn($c) => ['slug' => $c['slug'], 'name' => $c['name']])->prepend(['slug' => '', 'name' => __('header.all_categories')])->values()->all(); @endphp
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute top-full left-0 mt-1 w-48 bg-white border border-[#E8E6E1] shadow-lg z-50 rounded-lg overflow-hidden max-h-80 overflow-y-auto">
                            <template x-for="c in @js($catOptions)" :key="c.slug">
                                <button @click="cat = c; open = false" class="w-full text-left px-3 py-2 text-xs hover:bg-[#F5F5F4] transition flex items-center justify-between" :class="cat.slug === c.slug ? 'text-[#1B4332] font-semibold' : 'text-[#6B7280]'">
                                    <span x-text="c.name"></span>
                                    <svg x-show="cat.slug === c.slug" class="w-3.5 h-3.5 text-[#40916C]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                </button>
                            </template>
                        </div>
                        {{-- Suggestions --}}
                        <div x-show="show && query.length > 0" x-cloak class="absolute top-full left-0 right-0 mt-1 bg-white border border-[#E8E6E1] shadow-lg z-50 max-h-64 overflow-y-auto">
                            <p x-show="searching" class="flex items-center gap-2 px-3 py-2.5 text-sm text-[#6B7280]">
                                <svg class="w-3.5 h-3.5 animate-spin text-[#40916C]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                {{ __("header.searching") }}
                            </p>
                            <div x-show="!searching">
                                <template x-for="s in suggestions.filter(x => x.toLowerCase().includes(query.toLowerCase()))" :key="s">
                                    <a :href="base + '/' + loc + '/listing?q=' + encodeURIComponent(s) + (cat.slug ? '&category=' + encodeURIComponent(cat.slug) : '')" class="flex items-center gap-2 px-3 py-2.5 text-sm text-[#6B7280] hover:bg-[#F5F5F4] hover:text-[#1B4332] transition" x-text="s"></a>
                                </template>
                                <p x-show="suggestions.filter(x => x.toLowerCase().includes(query.toLowerCase())).length === 0" class="px-3 py-2.5 text-sm text-[#9CA3AF]">No results found</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-4 sm:gap-4 md:gap-5 shrink-0 ml-auto">
                    {{-- Language Toggle --}}
                    <div x-data="{ langOpen: false }" class="relative hidden md:block">
                        <button @click="langOpen = !langOpen" class="flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                            @if($localePrefix === 'en')
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 60 30"><rect width="60" height="30" fill="#012169"/><rect x="28" width="4" height="30" fill="#FFF"/><rect y="13" width="60" height="4" fill="#FFF"/><rect x="28" y="2" width="4" height="26" fill="#C8102E"/><rect y="14" width="60" height="2" fill="#C8102E"/><polygon points="0,0 15,0 30,15 30,0" fill="#FFF"/><polygon points="0,30 15,30 30,15 30,30" fill="#FFF"/><polygon points="60,0 45,0 30,15 30,0" fill="#FFF"/><polygon points="60,30 45,30 30,15 30,30" fill="#FFF"/><polygon points="0,0 15,0 30,15" fill="#C8102E"/><polygon points="0,30 15,30 30,15" fill="#C8102E"/><polygon points="60,0 45,0 30,15" fill="#C8102E"/><polygon points="60,30 45,30 30,15" fill="#C8102E"/></svg>
                            @else
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 60 30"><path fill="#006C35" d="M0 0v30h60V0z"/><text x="30" y="18" text-anchor="middle" font-size="7" font-family="system-ui,sans-serif" fill="#FFF" font-weight="bold">لا إله إلا الله</text><text x="30" y="26" text-anchor="middle" font-size="6" font-family="system-ui,sans-serif" fill="#FFF">محمد رسول الله</text></svg>
                            @endif
                            <span class="font-medium hidden lg:block">{{ strtoupper($localePrefix) }}</span>
                            <svg class="w-3 h-3" :class="langOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="langOpen" @click.away="langOpen = false" x-cloak class="absolute top-full right-0 mt-1 w-36 bg-white border border-[#E8E6E1] shadow-lg z-50 rounded-lg overflow-hidden">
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
                    {{-- Account dropdown (desktop) --}}
                    <div x-data="{ accOpen: false }" class="relative hidden md:block">
                        <button @click="accOpen = !accOpen" class="flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="hidden lg:block">{{ __("header.account") }}</span>
                            <svg class="w-3 h-3 hidden lg:block" :class="accOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="accOpen" @click.away="accOpen = false" x-cloak class="absolute top-full right-0 mt-1 w-52 bg-white border border-[#E8E6E1] shadow-lg z-50 rounded-lg overflow-hidden">
                            <template x-if="loggedIn">
                                <div>
                                    <a href="{{ locale_url('account') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ __("account.my_account") }}
                                    </a>
                                    <a href="{{ locale_url('account?tab=orders') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        {{ __("account.my_orders") }}
                                    </a>
                                    <a href="{{ locale_url('account?tab=addresses') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ __("account.addresses") }}
                                    </a>
                                    <a href="{{ locale_url('account?tab=security') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        {{ __("account.login_security") }}
                                    </a>
                                    <a href="{{ locale_url('account?tab=payments') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h4m-8 4h18a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        {{ __("account.payment_methods") }}
                                    </a>
                                    <a href="{{ locale_url('account?tab=settings') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ __("account.settings") }}
                                    </a>
                                    <hr class="border-[#E8E6E1]">
                                    <button @click="doLogout()" class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-500 hover:bg-red-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        {{ __("account.sign_out") }}
                                    </button>
                                </div>
                            </template>
                            <template x-if="!loggedIn">
                                <div>
                                    <a href="{{ locale_url('login') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                        {{ __("auth.login_btn") }}
                                    </a>
                                    <a href="{{ locale_url('register') }}" @click="accOpen = false" class="flex items-center gap-2 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] transition">
                                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                        {{ __("auth.sign_up") }}
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>
                    <a href="{{ locale_url('wishlist') }}" class="relative flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        <span x-text="wishlistCount" class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 bg-[#E08520] text-white text-xs flex items-center justify-center font-medium">0</span>
                    </a>
                    <a href="{{ locale_url('cart') }}" class="relative flex items-center gap-1.5 text-sm text-white/80 hover:text-[#95D5B2] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        <span x-text="cartCount" class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 bg-[#E08520] text-white text-xs flex items-center justify-center font-medium">0</span>
                    </a>
                    <button @click="mobMenu = true" class="md:hidden flex items-center text-white/80 hover:text-white transition p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            {{-- Row 2: Search (mobile) --}}
            <div class="md:hidden px-4 pb-3">
                <div class="relative" x-data="{ query: '', show: false, loc: '{{ session('locale', 'en') }}', base: '{{ request()->getBaseUrl() }}', suggestions: @js($searchSuggestions), timer: null, searching: false, go() { if (this.query.trim()) window.location=this.base + '/' + this.loc + '/listing?q=' + encodeURIComponent(this.query.trim()); }, enter(e) { if (e.key === 'Enter') this.go(); }, onInput() { clearTimeout(this.timer); const q = this.query.trim(); this.show = q.length > 0; if (!q) { this.suggestions = @js($searchSuggestions); this.searching = false; return; } this.searching = true; this.timer = setTimeout(async () => { try { const res = await fetch(this.base + '/' + this.loc + '/search/suggestions?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } }); if (!res.ok) throw 0; const data = await res.json(); if (this.query.trim() === q) this.suggestions = data; } catch (e) {} if (this.query.trim() === q) this.searching = false; }, 250); } }">
                    <div class="flex items-center bg-white rounded-full overflow-hidden border border-[#E8E6E1]">
                        <input type="text" placeholder="{{ __("header.search_placeholder") }}" x-model="query" @keydown="enter($event)" @input="onInput()" @focus="show = true" @click.away="show = false" class="flex-1 px-4 py-2 text-sm bg-transparent border-0 focus:outline-none focus:ring-0 text-[#1A1A1A] placeholder-[#9CA3AF] min-w-0">
                        <button @click="go()" class="flex items-center justify-center w-10 h-9 bg-[#40916C] text-white shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </div>
                    {{-- Suggestions --}}
                    <div x-show="show && query.length > 0" x-cloak class="absolute top-full left-0 right-0 mt-1 bg-white border border-[#E8E6E1] shadow-lg z-50 max-h-64 overflow-y-auto rounded-lg">
                        <p x-show="searching" class="flex items-center gap-2 px-3 py-2.5 text-sm text-[#6B7280]">
                            <svg class="w-3.5 h-3.5 animate-spin text-[#40916C]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            {{ __("header.searching") }}
                        </p>
                        <div x-show="!searching">
                            <template x-for="s in suggestions.filter(x => x.toLowerCase().includes(query.toLowerCase()))" :key="s">
                                <a :href="base + '/' + loc + '/listing?q=' + encodeURIComponent(s)" class="flex items-center gap-2 px-3 py-2.5 text-sm text-[#6B7280] hover:bg-[#F5F5F4] hover:text-[#1B4332] transition" x-text="s"></a>
                            </template>
                            <p x-show="suggestions.filter(x => x.toLowerCase().includes(query.toLowerCase())).length === 0" class="px-3 py-2.5 text-sm text-[#9CA3AF]">No results found</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Navigation --}}
        <nav x-data="{ scrolled: false, canLeft: false, canRight: false, s(px) { const d = document.dir === 'rtl' ? -1 : 1; this.$refs.c.scrollBy({ left: px * d, behavior: 'smooth' }); }, updateArrows() { const el = this.$refs.c; const max = el.scrollWidth - el.clientWidth; const cur = Math.abs(el.scrollLeft); this.canLeft = cur > 1; this.canRight = cur < max - 1; } }" @scroll.window="scrolled = window.scrollY > 0" @resize.window="updateArrows()" x-init="updateArrows(); setTimeout(updateArrows, 150)" :class="scrolled && 'icons-hidden'" class="border-t border-[#E8E6E1] bg-white">
            <div class="max-w-7xl mx-auto px-4 flex items-center">
                <button @click="s(-260)" :class="canLeft ? '' : 'opacity-0 pointer-events-none'" class="shrink-0 w-8 h-8 flex items-center justify-center rounded-full border border-[#E8E6E1] bg-white text-[#1B4332] hover:bg-[#D4EDDA] transition shadow-sm mr-1" aria-label="{{ __("nav.scroll_left") }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div x-ref="c" @scroll="updateArrows()" class="flex-1 flex items-center gap-0 overflow-x-auto scrollbar-hide">
                    <a href="{{ locale_url('listing') }}" class="nav-link">
                        <span class="nav-icon text-[#40916C]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg></span>
                        <span>{{ __("nav.all_categories") }}</span>
                    </a>
                    @php $navCategories = allCategories(); @endphp
                    @foreach($navCategories as $nc)
                    <a href="{{ locale_url('listing?category=' . $nc['slug']) }}" class="nav-link">
                        <span class="nav-icon text-[#40916C]">{!! categoryIcon($nc['icon']) !!}</span>
                        <span>{{ $nc['name'] }}</span>
                    </a>
                    @endforeach
                </div>
                <a href="{{ locale_url('offers') }}" class="nav-link offers-link shrink-0 border-l border-[#E8E6E1]">
                    <span class="nav-icon text-[#E08520]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg></span>
                    <span class="text-[#E08520]">{{ __("nav.offers") }}</span>
                </a>
                <button @click="s(260)" :class="canRight ? '' : 'opacity-0 pointer-events-none'" class="shrink-0 w-8 h-8 flex items-center justify-center rounded-full border border-[#E8E6E1] bg-white text-[#1B4332] hover:bg-[#D4EDDA] transition shadow-sm ml-1" aria-label="{{ __("nav.scroll_right") }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </nav>
    </header>
    @endif

    {{-- Hamburger Drawer (mobile) --}}
    <div x-show="mobMenu" x-cloak class="fixed inset-0 z-[200] md:hidden">
        <div @click="mobMenu = false" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute top-0 left-0 bottom-0 w-72 max-w-[85vw] bg-white shadow-xl overflow-y-auto">
            <div class="flex items-center justify-between p-4 border-b border-[#E8E6E1]">
                <img src="/images/Horizontal-Logo-Dark.png" alt="Mazaya" class="h-9 w-auto">
                <button @click="mobMenu = false" class="text-[#6B7280] hover:text-[#1A1A1A] text-xl leading-none">&times;</button>
            </div>
            {{-- User area --}}
            <div class="p-4 border-b border-[#E8E6E1]">
                <template x-if="!loggedIn">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#D4EDDA] flex items-center justify-center text-[#1B4332]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <a href="{{ locale_url('login') }}" @click="mobMenu = false" class="block text-sm font-semibold text-[#1A1A1A]">{{ __("auth.login_btn") }}</a>
                            <a href="{{ locale_url('register') }}" @click="mobMenu = false" class="block text-xs text-[#6B7280]">{{ __("auth.sign_up") }}</a>
                        </div>
                    </div>
                </template>
                <template x-if="loggedIn">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#1B4332] flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-[#1A1A1A]">{{ __("header.account") }}</p>
                            <a href="{{ locale_url('account') }}" @click="mobMenu = false" class="text-xs text-[#6B7280]">{{ __("account.my_account") }}</a>
                        </div>
                    </div>
                </template>
            </div>
            {{-- Quick links --}}
            <div class="px-4 py-3 border-b border-[#E8E6E1]">
                <a href="{{ locale_url('') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                    <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    {{ __("nav.home") }}
                </a>
                <a href="{{ locale_url('cart') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                    <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    {{ __("header.cart") }}
                </a>
                <a href="{{ locale_url('listing') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                    <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    {{ __("nav.shop_items") }}
                </a>
            </div>

            {{-- Account shortcuts (mobile) --}}
            <template x-if="loggedIn">
                <div class="px-4 py-3 border-b border-[#E8E6E1]">
                    <p class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mb-3">{{ __("account.title") }}</p>
                    <div class="space-y-0.5">
                        <a href="{{ locale_url('account?tab=addresses') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                            <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ __("account.addresses") }}
                        </a>
                        <a href="{{ locale_url('account?tab=orders') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                            <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            {{ __("account.my_orders") }}
                        </a>
                        <a href="{{ locale_url('account?tab=security') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                            <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            {{ __("account.login_security") }}
                        </a>
                        <a href="{{ locale_url('account?tab=payments') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                            <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h4m-8 4h18a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ __("account.payment_methods") }}
                        </a>
                        <a href="{{ locale_url('account?tab=settings') }}" @click="mobMenu = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                            <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ __("account.settings") }}
                        </a>
                    </div>
                </div>
            </template>

            {{-- Contact & Support --}}
            <div class="px-4 py-3 border-b border-[#E8E6E1]">
                <p class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mb-3">{{ __("header.topbar.support") }}</p>
                <div class="space-y-2">
                    <a href="tel:+966572218728" dir="ltr" class="flex items-center gap-3 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        +966572218728
                    </a>
                    <a href="mailto:marketing@mazayahyper.com" class="flex items-center gap-3 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        marketing@mazayahyper.com
                    </a>
                    <a href="https://www.instagram.com/mazayafoods/" target="_blank" rel="noopener" class="flex items-center gap-3 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16a4 4 0 100-8 4 4 0 000 8z"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                        Instagram
                    </a>
                    <a href="https://www.whatsapp.com/channel/0029Vb6LK5ILNSaAwQwPNe05" target="_blank" rel="noopener" class="flex items-center gap-3 px-3 py-2 text-sm text-[#1A1A1A] hover:bg-[#F5F5F4] rounded-lg transition">
                        <svg class="w-4 h-4 text-[#40916C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12c0 1.9.5 3.69 1.38 5.24L2 22l4.92-1.35A9.95 9.95 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm-1.6 15.15c-1.4-.75-2.55-1.86-3.47-3.18-.6-.85-1.35-2.18-1.23-3.45.13-1.46 1.08-2.75 2.42-3.12.4-.11.78.05.9.42l.35 1.05c.1.3-.02.63-.3.8l-.32.2c-.22.14-.33.4-.21.63.45.88 1.06 1.67 1.85 2.28.24.19.55.14.74-.09l.55-.65c.2-.24.53-.31.8-.16l1.6.95c.27.16.39.48.3.77-.38 1.25-1.45 2.14-2.78 2.14-.5 0-.9-.07-1.3-.24z"/></svg>
                        WhatsApp Channel
                    </a>
                </div>
            </div>
            {{-- Language toggle --}}
            <div class="p-4">
                <p class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mb-3">{{ __("header.language") }}</p>
                <div class="flex gap-2">
                    <a href="{{ $enUrl }}" @click="mobMenu = false" class="flex-1 flex items-center justify-center gap-2 px-3 py-2.5 text-sm rounded-lg border {{ $localePrefix === 'en' ? 'border-[#1B4332] bg-[#D4EDDA] text-[#1B4332] font-semibold' : 'border-[#E8E6E1] text-[#6B7280] hover:bg-[#F5F5F4]' }} transition">
                        <svg class="w-5 h-5" viewBox="0 0 60 30"><rect width="60" height="30" fill="#012169"/><rect x="28" width="4" height="30" fill="#FFF"/><rect y="13" width="60" height="4" fill="#FFF"/><rect x="28" y="2" width="4" height="26" fill="#C8102E"/><rect y="14" width="60" height="2" fill="#C8102E"/><polygon points="0,0 15,0 30,15 30,0" fill="#FFF"/><polygon points="0,30 15,30 30,15 30,30" fill="#FFF"/><polygon points="60,0 45,0 30,15 30,0" fill="#FFF"/><polygon points="60,30 45,30 30,15 30,30" fill="#FFF"/><polygon points="0,0 15,0 30,15" fill="#C8102E"/><polygon points="0,30 15,30 30,15" fill="#C8102E"/><polygon points="60,0 45,0 30,15" fill="#C8102E"/><polygon points="60,30 45,30 30,15" fill="#C8102E"/></svg>
                        EN
                    </a>
                    <a href="{{ $arUrl }}" @click="mobMenu = false" class="flex-1 flex items-center justify-center gap-2 px-3 py-2.5 text-sm rounded-lg border {{ $localePrefix === 'ar' ? 'border-[#1B4332] bg-[#D4EDDA] text-[#1B4332] font-semibold' : 'border-[#E8E6E1] text-[#6B7280] hover:bg-[#F5F5F4]' }} transition">
                        <svg class="w-5 h-5" viewBox="0 0 60 30"><path fill="#006C35" d="M0 0v30h60V0z"/><text x="30" y="20" text-anchor="middle" font-size="10" font-family="system-ui,sans-serif" fill="#FFF" font-weight="bold">لا إله إلا الله</text><text x="30" y="28" text-anchor="middle" font-size="8" font-family="system-ui,sans-serif" fill="#FFF">محمد رسول الله</text></svg>
                        AR
                    </a>
                </div>
            </div>
        </div>
    </div>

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
    @if(!isset($hideFooter) || !$hideFooter)
    <footer class="bg-[#1A1A1A] text-[#9CA3AF] mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                <div>
                    <div class="mb-4">
                        <img src="/images/Horizontal-Logo-Light.png" alt="Mazaya" class="h-8 w-auto">
                    </div>
                    <p class="text-sm leading-relaxed text-[#9CA3AF]">{{ __("footer.description") }}</p>
                    <div class="mt-5">
                        <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">{{ __("footer.follow_us") }}</h4>
                        <div class="flex items-center gap-3">
                            <a href="https://www.instagram.com/mazayafoods/" target="_blank" rel="noopener" aria-label="Instagram" class="flex items-center justify-center w-9 h-9 rounded-full bg-white/5 text-[#9CA3AF] hover:text-white hover:bg-[#40916C] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16a4 4 0 100-8 4 4 0 000 8z"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                            </a>
                            <a href="https://www.whatsapp.com/channel/0029Vb6LK5ILNSaAwQwPNe05" target="_blank" rel="noopener" aria-label="WhatsApp Channel" class="flex items-center justify-center w-9 h-9 rounded-full bg-white/5 text-[#9CA3AF] hover:text-white hover:bg-[#40916C] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12c0 1.9.5 3.69 1.38 5.24L2 22l4.92-1.35A9.95 9.95 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm-1.6 15.15c-1.4-.75-2.55-1.86-3.47-3.18-.6-.85-1.35-2.18-1.23-3.45.13-1.46 1.08-2.75 2.42-3.12.4-.11.78.05.9.42l.35 1.05c.1.3-.02.63-.3.8l-.32.2c-.22.14-.33.4-.21.63.45.88 1.06 1.67 1.85 2.28.24.19.55.14.74-.09l.55-.65c.2-.24.53-.31.8-.16l1.6.95c.27.16.39.48.3.77-.38 1.25-1.45 2.14-2.78 2.14-.5 0-.9-.07-1.3-.24z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">{{ __("footer.customer_service") }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ locale_url('help-center') }}" class="hover:text-[#40916C] transition">{{ __("footer.help_center") }}</a></li>
                        <li><a href="{{ locale_url('returns') }}" class="hover:text-[#40916C] transition">{{ __("footer.returns") }}</a></li>
                        <li><a href="{{ locale_url('delivery-info') }}" class="hover:text-[#40916C] transition">{{ __("footer.delivery_info") }}</a></li>
                        <li><a href="{{ locale_url('terms') }}" class="hover:text-[#40916C] transition">{{ __("footer.terms_of_service") }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">{{ __("footer.download_app") }}</h4>
                    <p class="text-sm text-[#9CA3AF] mb-3">{{ __("footer.download_subtitle") }}</p>
                    <div class="space-y-2">
                        <span class="flex items-center gap-2 px-3 py-2 bg-white/5 text-xs hover:bg-white/10 transition cursor-pointer rounded-lg">Google Play</span>
                        <span class="flex items-center gap-2 px-3 py-2 bg-white/5 text-xs hover:bg-white/10 transition cursor-pointer rounded-lg">App Store</span>
                    </div>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-stone-800 text-xs text-center text-[#6B7280]">
                &copy; {{ date('Y') }} Hyper Mazaya. {{ __("footer.rights") }}
            </div>
        </div>
    </footer>
    @endif

    <style>
        .nav-link { display: inline-flex; flex-direction: column; align-items: center; padding: 0.5rem 1rem; font-size: 0.875rem; color: #1B4332; white-space: nowrap; transition: all 0.3s ease; gap: 4px; }
        .icons-hidden .nav-link { gap: 0; padding-top: 0.6rem; padding-bottom: 0.6rem; }
        .nav-link:hover { color: #1B4332; background: linear-gradient(to bottom, #D4EDDA, #fff); }
        .nav-link.offers-link:hover { background: linear-gradient(to bottom, #FFE0B2, #fff); }
        .nav-link.active { color: #1B4332; font-weight: 600; }
        .nav-icon { transition: opacity 0.3s ease, transform 0.3s ease, max-height 0.3s ease, margin 0.3s ease; max-height: 20px; overflow: hidden; }
        .icons-hidden .nav-icon { opacity: 0; transform: translateY(-6px); max-height: 0; margin: 0; }
        .section-title { font-size: 1.25rem; font-weight: 700; color: #1B4332; }
        .section-link { font-size: 0.875rem; font-weight: 500; color: #40916C; transition: color 0.2s; }
        .section-link:hover { color: #1B4332; }
    </style>

    {{-- Profile Modal --}}
    <div x-show="profModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center bg-black/30" @click.away="dismissProfile">
        <div class="bg-white w-full max-w-sm mx-4 shadow-xl rounded-lg overflow-hidden p-6 text-center">
            <div class="w-12 h-12 mx-auto bg-[#FFE0B2] rounded-full flex items-center justify-center mb-3">
                <svg class="w-6 h-6 text-[#E08520]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-[#1A1A1A] mb-1">{{ __("profile_modal.title") }}</h3>
            <p class="text-xs text-[#6B7280] mb-5">{{ __("profile_modal.message") }}</p>
            <div class="flex items-center gap-3">
                <a href="{{ locale_url('account') }}" @click="dismissProfile" class="flex-1 py-2.5 text-xs font-medium text-white bg-[#1B4332] hover:bg-[#143A2A] transition rounded-lg text-center">{{ __("profile_modal.update") }}</a>
                <button @click="dismissProfile" class="flex-1 py-2.5 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] hover:bg-[#F5F5F4] transition rounded-lg">{{ __("profile_modal.later") }}</button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('click', function(e) {
            var el = e.target.closest('a');
            if (el && el.hostname === window.location.hostname && el.target !== '_blank' && !el.hasAttribute('download')) {
                sessionStorage.setItem('_fresh', '1');
            }
        });
        document.addEventListener('submit', function() {
            sessionStorage.setItem('_fresh', '1');
        });
    </script>

    {{-- Back to Top --}}
    <button x-show="top" x-cloak @click="window.scrollTo({top:0,behavior:'smooth'})" class="fixed bottom-6 right-4 z-[140] w-10 h-10 rounded-full bg-[#1B4332] text-white shadow-lg flex items-center justify-center hover:bg-[#143A2A] transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
    </button>

    {{-- Cart Flash --}}
    <div id="cart-flash" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[150] px-4 py-2.5 bg-[#1B4332] text-white text-sm font-medium rounded-lg shadow-lg opacity-0 pointer-events-none transition-opacity duration-300"></div>

    {{-- Max Qty Dialog --}}
    <div id="max-qty-dialog" class="fixed inset-0 z-[200] hidden items-center justify-center px-4">
        <div id="max-qty-backdrop" class="absolute inset-0 bg-black/50"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
            <div class="mx-auto mb-3 w-12 h-12 rounded-full bg-[#FFF3E0] flex items-center justify-center">
                <svg class="w-6 h-6 text-[#E08520]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <p id="max-qty-text" class="text-sm font-semibold text-[#1A1A1A]"></p>
            <button id="max-qty-ok" class="mt-4 px-6 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-semibold hover:bg-[#143A2A] transition">{{ __('common.ok') }}</button>
        </div>
    </div>

    <script>
        (function () {
            var CSRF = '{{ csrf_token() }}';

            function post(url, data) {
                return fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                }).then(function (r) { return r.json(); });
            }

            function updateBadge(count) {
                document.dispatchEvent(new CustomEvent('cart:update', { detail: count, bubbles: true }));
            }

            function updateWishlistBadge(count) {
                document.dispatchEvent(new CustomEvent('wishlist:update', { detail: count, bubbles: true }));
            }

            function setWishlistActive(el, active) {
                if (!el) return;
                el.classList.toggle('text-[#E08520]', active);
                el.classList.toggle('border-[#E08520]', active);
                var svg = el.querySelector('svg');
                if (svg) svg.setAttribute('fill', active ? 'currentColor' : 'none');
            }

            function flash(text) {
                var el = document.getElementById('cart-flash');
                if (!el) return;
                el.textContent = text;
                el.classList.remove('opacity-0', 'pointer-events-none');
                clearTimeout(el._t);
                el._t = setTimeout(function () { el.classList.add('opacity-0', 'pointer-events-none'); }, 2200);
            }

            var MAX_QTY_MSG = '{{ __("cart.max_qty_notice") }}';

            function showMaxQtyDialog(max) {
                var dlg = document.getElementById('max-qty-dialog');
                var txt = document.getElementById('max-qty-text');
                if (!dlg || !txt) return;
                txt.textContent = MAX_QTY_MSG.replace('{max}', max);
                dlg.classList.remove('hidden');
                dlg.classList.add('flex');
            }

            function hideMaxQtyDialog() {
                var dlg = document.getElementById('max-qty-dialog');
                if (!dlg) return;
                dlg.classList.add('hidden');
                dlg.classList.remove('flex');
            }

            function handleMaxed(d) {
                if (d && d.maxed && d.max_qty) {
                    showMaxQtyDialog(d.max_qty);
                    return true;
                }
                return false;
            }

            document.addEventListener('click', function (e) {
                if (e.target && (e.target.id === 'max-qty-ok' || e.target.id === 'max-qty-backdrop')) {
                    hideMaxQtyDialog();
                }
            });

            window.addToCart = function (itemNo, uom, barcode, qty) {
                qty = qty || 1;
                return post('{{ url(app()->getLocale() . "/cart/add") }}', { item_no: itemNo, uom: uom || '', barcode: barcode || '', qty: qty }).then(function (d) {
                    if (d && d.success) {
                        updateBadge(d.count);
                        updateWishlistBadge(d.wishlist_count);
                        if (!handleMaxed(d)) {
                            flash('{{ __("cart.added") }}');
                        }
                    }
                    return d;
                });
            };

            window.updateCartQty = function (itemNo, uom, barcode, qty) {
                return post('{{ url(app()->getLocale() . "/cart/update") }}', { item_no: itemNo, uom: uom || '', barcode: barcode || '', qty: qty }).then(function (d) {
                    if (d && d.success) {
                        updateBadge(d.count);
                        handleMaxed(d);
                    }
                    return d;
                });
            };

            window.removeFromCart = function (itemNo, uom, barcode) {
                return post('{{ url(app()->getLocale() . "/cart/remove") }}', { item_no: itemNo, uom: uom || '', barcode: barcode || '' }).then(function (d) {
                    if (d && d.success) {
                        updateBadge(d.count);
                    }
                    return d;
                });
            };

            window.clearCart = function () {
                return post('{{ url(app()->getLocale() . "/cart/clear") }}', {}).then(function (d) {
                    if (d && d.success) {
                        updateBadge(d.count);
                        flash('{{ __("cart.cleared") }}');
                    }
                    return d;
                });
            };

            window.toggleWishlist = function (itemNo, uom, barcode, el) {
                post('{{ url(app()->getLocale() . "/wishlist/toggle") }}', { item_no: itemNo, uom: uom || '', barcode: barcode || '' }).then(function (d) {
                    if (d && d.success) {
                        updateWishlistBadge(d.count);
                        flash(d.active ? '{{ __("wishlist.added") }}' : '{{ __("wishlist.removed") }}');
                        setWishlistActive(el, d.active);
                    }
                });
            };

            window.removeFromWishlist = function (itemNo, uom, barcode) {
                return post('{{ url(app()->getLocale() . "/wishlist/remove") }}', { item_no: itemNo, uom: uom || '', barcode: barcode || '' }).then(function (d) {
                    if (d && d.success) {
                        updateWishlistBadge(d.count);
                    }
                    return d;
                });
            };
        })();
    </script>
</body>
</html>
