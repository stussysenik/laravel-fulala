<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=1080, height=1920, initial-scale=1">
    <title>TV Info — FULALA</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=chewy:400|outfit:400,600,700" rel="stylesheet" />
    <style>
        body { width: 1080px; height: 1920px; overflow: hidden; font-size: 24px; }
    </style>
</head>
<body class="bg-fulala-cream font-sans">
    <div class="p-16 h-full flex flex-col items-center justify-center text-center">
        <h1 class="font-display text-7xl text-fulala-red mb-8">FULALA</h1>
        <p class="text-3xl text-fulala-brown/70 mb-12">Old School New Soul</p>

        <div class="space-y-6 text-2xl text-fulala-brown/60">
            <p>Fresh noodles, dumplings & snacks</p>
            <p>Kostečná 121/3, Prague 1</p>
            <p>Mon–Sun 11:00–22:00</p>
        </div>

        @if($featured->isNotEmpty())
        <div class="mt-12 w-full max-w-2xl">
            <h2 class="font-bold text-3xl text-fulala-red mb-4">Today's Highlights</h2>
            <div class="space-y-4">
                @foreach($featured as $item)
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex justify-between">
                        <span class="font-bold text-2xl">{{ $item->name }}</span>
                        <span class="text-fulala-red font-bold text-2xl">{{ $item->price }} Kč</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</body>
</html>
