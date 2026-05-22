<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ config('app.name', 'FULALA') }} — Old School New Soul</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=chewy:400|outfit:400,500,600,700" rel="stylesheet" />
    @inertiaHead
</head>
<body class="bg-fulala-cream text-fulala-brown font-sans antialiased">
    @inertia
</body>
</html>
