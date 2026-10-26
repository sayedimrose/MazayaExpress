<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Management') · Hyper Mazaya</title>
    <link rel="icon" type="image/png" href="/images/Icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdn.tailwindcss.com">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@300;400;500;600;700;800&family=Zain:wght@200;300;400;700;800;900&display=swap">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f7f3',
                            100: '#dcece2',
                            200: '#b9d8c6',
                            300: '#8fbca5',
                            400: '#5f9a7f',
                            500: '#3f7d63',
                            600: '#2c634d',
                            700: '#1B4332',
                            800: '#17382a',
                            900: '#122c21',
                        },
                    },
                },
            },
        };
    </script>

    <style>
        body { font-family: 'Google Sans Flex', 'Zain', sans-serif; color: #2d2d2d; }
        [x-cloak] { display: none !important; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    @yield('head')
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen">
        @include('management.partials.sidebar')

        <div class="flex min-h-screen flex-col lg:pl-64">
            @include('management.partials.topbar')

            <main class="flex-1 p-4 lg:p-6">
                @yield('content')
            </main>

            @include('management.partials.footer')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
