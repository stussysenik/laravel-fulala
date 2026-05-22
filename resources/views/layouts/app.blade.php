<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FULALA') — Old School New Soul</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=chewy:400|outfit:400,500,600,700" rel="stylesheet" />
</head>
<body class="bg-fulala-cream text-fulala-brown font-sans antialiased">
    <nav class="bg-white/90 backdrop-blur border-b border-fulala-orange sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/" class="font-display text-2xl text-fulala-red">FULALA</a>
            <div class="flex gap-6 text-sm font-medium">
                <a href="/menu" class="hover:text-fulala-red transition">@lang('Menu')</a>
                <a href="/story" class="hover:text-fulala-red transition">@lang('Story')</a>
                <a href="/gallery" class="hover:text-fulala-red transition">@lang('Gallery')</a>
                <a href="/reservations" class="hover:text-fulala-red transition">@lang('Reservations')</a>
                <a href="/contact" class="hover:text-fulala-red transition">@lang('Contact')</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-fulala-brown text-white/80 py-8 mt-16 text-sm">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>Kostečná 121/3, Prague 1 · Mon–Sun 11:00–22:00</p>
            <p class="mt-1">ahoj@fulala.cz</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
