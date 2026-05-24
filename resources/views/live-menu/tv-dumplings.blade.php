<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TV Dumplings — FULALA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=chewy:400|outfit:400,600,700" rel="stylesheet" />
    <style>
        .tv-wrapper { min-height: 100dvh; display: flex; flex-direction: column; }
        .tv-card { background: rgba(255,255,255,.1); border-radius: .75rem; padding: 1.5rem; }

        @media (min-height: 1000px) {
            .tv-wrapper { padding: 2rem; }
            .tv-title { font-size: 4rem; }
            .tv-card { padding: 2.5rem; border-radius: 1.25rem; }
            .tv-item-name { font-size: 2.5rem; }
            .tv-item-price { font-size: 2.75rem; }
            .tv-item-local { font-size: 1.25rem; }
            .tv-item-desc { font-size: 1.125rem; }
        }

        @media (min-height: 1500px) {
            .tv-title { font-size: 5rem; }
            .tv-card { padding: 3rem; }
            .tv-item-name { font-size: 3rem; }
            .tv-item-price { font-size: 3.5rem; }
        }

        @media (max-height: 499px) {
            .tv-title { font-size: 1.5rem; margin-bottom: .5rem; }
            .tv-card { padding: .5rem .75rem; }
            .tv-item-name { font-size: 1rem; }
            .tv-item-price { font-size: 1rem; }
        }
    </style>
</head>
<body class="bg-#EF4136 text-white font-sans">
    <div class="tv-wrapper p-3 sm:p-4 md:p-6">
        <div class="max-w-6xl mx-auto w-full flex-1 flex flex-col">
            <h1 class="tv-title font-display text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-center mb-4 sm:mb-6 md:mb-8">Steamed Dumplings</h1>
            <div class="flex-1 grid gap-3 sm:gap-4" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
                @foreach($items as $item)
                <div class="tv-card">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h2 class="tv-item-name font-bold text-xl sm:text-2xl mb-1">{{ $item->name_local ?? $item->name }}</h2>
                            @if($item->name_chinese)
                                <p class="tv-item-local text-white/40 text-xs sm:text-sm mb-1">{{ $item->name_chinese }}</p>
                            @endif
                        </div>
                        <span class="tv-item-price font-bold text-xl sm:text-2xl ml-4 flex-shrink-0">{{ $item->price }} Kč</span>
                    </div>
                    @if($item->description)
                        <p class="tv-item-desc text-white/60 text-xs sm:text-sm mb-3">{{ $item->description }}</p>
                    @endif
                    @if($item->price_tiers)
                        <div class="flex flex-wrap gap-2 mb-3">
                            @foreach($item->price_tiers as $tier)
                                <span class="text-xs text-white/80 bg-white/20 rounded-full px-2.5 py-1">{{ $tier['quantity'] }}: {{ $tier['price'] }} Kč</span>
                            @endforeach
                        </div>
                    @endif
                    <div class="flex flex-wrap gap-2 mt-auto">
                        @if($item->is_gluten_free)<span class="text-xs text-white/70 bg-white/20 rounded-full px-2 py-1">GF</span>@endif
                        @if($item->is_sweet)<span class="text-xs text-white/70 bg-white/20 rounded-full px-2 py-1">Sweet</span>@endif
                        @foreach($item->dietary_tags ?? [] as $tag)<span class="text-xs text-white/70 bg-white/20 rounded-full px-2 py-1">{{ $tag }}</span>@endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>
