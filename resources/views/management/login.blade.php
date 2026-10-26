<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in — Management · Hyper Mazaya</title>
    <link rel="icon" type="image/png" href="/images/Icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@300;400;500;600;700;800&family=Zain:wght@200;300;400;700;800;900&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>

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
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-900 via-brand-800 to-brand-600">
    {{-- Header --}}
    <header class="flex items-center gap-3 px-5 py-4">
        <a href="{{ url('/management') }}" class="flex items-center gap-2">
            <img src="/images/Icon.png" alt="Hyper Mazaya" class="h-8 w-8 rounded-lg bg-white/10 object-contain p-1">
            <span class="text-sm font-bold tracking-wide text-white">Hyper Mazaya</span>
            <span class="rounded-full bg-white/15 px-2 py-0.5 text-[11px] font-medium text-brand-100">Management</span>
        </a>
        <div class="flex-1"></div>
        <a href="{{ url('/') }}" class="text-xs text-brand-100/70 transition hover:text-white">Back to store</a>
    </header>

    {{-- Card --}}
    <div class="flex items-center justify-center px-4 py-10 sm:py-16">
        <div class="w-full max-w-sm">
            <div class="rounded-2xl bg-white p-8 shadow-2xl">
                <div class="mb-6">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-brand-700 text-white shadow">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">Sign in</h1>
                    <p class="mt-1 text-sm text-gray-500">Management panel access only.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('management.login.post') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20"
                            placeholder="Enter your username"
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20"
                            placeholder="Enter your password"
                        >
                    </div>

                    <label class="flex cursor-pointer select-none items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-brand-700 focus:ring-brand-500">
                        Remember me
                    </label>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-brand-700 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-500/40"
                    >
                        Sign in
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-brand-100/70">
                Management sessions are independent of the storefront account.
            </p>
        </div>
    </div>
</body>
</html>
