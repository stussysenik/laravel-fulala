<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#EF4136">
    <title inertia>{{ config('app.name', 'FULALA') }}</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=chewy:400|outfit:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="bg-#FFF8F0 text-#1C1917 font-sans antialiased" style="--color-primary: {{ $page['props']['theme']['primary'] ?? '#EF4136' }}; --color-primary-dark: {{ $page['props']['theme']['primaryDark'] ?? '#C62828' }}; --color-bg: {{ $page['props']['theme']['bg'] ?? '#FFF8F0' }}; --color-text: {{ $page['props']['theme']['text'] ?? '#5C3D2E' }}; --color-text-muted: {{ $page['props']['theme']['textMuted'] ?? '#A8A29E' }}; --radius: {{ $page['props']['theme']['radius'] ?? '8px' }};">
    @inertia
</body>
</html>
