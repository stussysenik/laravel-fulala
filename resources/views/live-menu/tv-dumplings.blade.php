<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=1080, height=1920, initial-scale=1">
    <title>TV Dumplings — FULALA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=chewy:400|outfit:400,600,700" rel="stylesheet" />
    <style>
        body { width: 1080px; height: 1920px; overflow: hidden; font-size: 24px; }
        .tv-item { min-height: 160px; }
        .tv-img { width: 180px; height: 180px; }
    </style>
</head>
<body class="bg-fulala-cream font-sans">
    <div class="p-12 h-full flex flex-col">
        <h1 class="font-display text-6xl text-center text-fulala-red mb-10">Steamed Dumplings</h1>
        <div class="flex-1 space-y-6">
            @foreach($items as $item)
            <div class="tv-item flex items-center gap-8 bg-white rounded-2xl p-6 shadow-sm">
                @if($item->image_url)
                    <img src="{{ $item->image_url }}" class="tv-img rounded-xl object-cover shrink-0">
                @endif
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="font-bold text-3xl">{{ $item->name_local ?? $item->name }}</h2>
                            @if($item->name_chinese)
                                <p class="text-2xl text-fulala-brown/40 mt-1">{{ $item->name_chinese }}</p>
                            @endif
                        </div>
                        <span class="font-bold text-fulala-red text-4xl">{{ $item->price }} Kč</span>
                    </div>
                    @if($item->price_tiers)
                        <div class="flex gap-4 mt-3">
                            @foreach($item->price_tiers as $tier)
                                <span class="text-xl bg-fulala-orange px-4 py-1 rounded-full">{{ $tier['quantity'] }}: {{ $tier['price'] }} Kč</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
