<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Live Menu — FULALA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=chewy:400|outfit:400,500,600,700" rel="stylesheet" />
</head>
<body class="bg-fulala-cream font-sans antialiased">
    <div id="menu-root" class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="font-display text-4xl text-center text-fulala-red mb-8">Live Menu</h1>
        @foreach($categories as $category)
        <div class="mb-8" data-category="{{ $category->id }}">
            <h2 class="font-display text-2xl text-fulala-brown border-b-2 border-fulala-orange pb-2 mb-4">
                {{ $category->name_local ?? $category->name }}
            </h2>
            <div class="space-y-2">
                @foreach($category->menuItems as $item)
                <div class="flex justify-between items-center bg-white rounded-lg p-3 shadow-sm" data-item="{{ $item->id }}">
                    <div>
                        <span class="font-semibold">{{ $item->name }}</span>
                        @if($item->name_local)
                            <span class="text-sm text-gray-400 ml-2">{{ $item->name_local }}</span>
                        @endif
                        @if(!$item->is_available)
                            <span class="text-xs bg-red-100 text-red-600 px-1 py-0.5 rounded ml-2">Sold Out</span>
                        @endif
                    </div>
                    <span class="font-bold text-fulala-red">{{ $item->price }} Kč</span>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    @if(config('broadcasting.default') === 'reverb')
    <script type="module">
        import Echo from 'laravel-echo';
        import Pusher from 'pusher-js';
        import { decode } from '@msgpack/msgpack';

        window.Pusher = Pusher;
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ config("broadcasting.connections.reverb.key") }}',
            wsHost: '{{ config("broadcasting.connections.reverb.options.host") }}',
            wsPort: {{ config("broadcasting.connections.reverb.options.port") }},
            wssPort: {{ config("broadcasting.connections.reverb.options.port") }},
            forceTLS: false,
            enabledTransports: ['ws'],
            namespace: 'App.Events',
        });

        window.Echo.channel('menu').listen('.menu.updated', (e) => {
            const raw = e._mp;
            if (raw) {
                const data = decode(Uint8Array.from(atob(raw), c => c.charCodeAt(0)));
                console.log('Menu update (msgpack):', data);
                // In production: update DOM via data attributes
                if (data.a === 'updated' || data.a === 'created') {
                    const el = document.querySelector(`[data-item="${data.d.i}"]`);
                    if (el && data.d.a === false) {
                        el.querySelector('.font-semibold').insertAdjacentHTML('afterend',
                            '<span class="text-xs bg-red-100 text-red-600 px-1 py-0.5 rounded ml-2">Sold Out</span>');
                    }
                }
            }
        });
    </script>
    @endif
</body>
</html>
