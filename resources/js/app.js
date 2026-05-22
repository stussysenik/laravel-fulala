import Alpine from 'alpinejs';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { decode } from '@msgpack/msgpack';

window.Alpine = Alpine;
Alpine.start();

// ── MessagePack WebSocket client ──
window.Pusher = Pusher;
const echo = new Echo({
    broadcaster: 'reverb',
    key: 'fulala-key',
    wsHost: window.location.hostname,
    wsPort: 8080,
    wssPort: 8080,
    forceTLS: false,
    enabledTransports: ['ws'],
});

echo.channel('menu').listen('.menu.updated', (e) => {
    if (!e._mp) return;
    const data = decode(Uint8Array.from(atob(e._mp), c => c.charCodeAt(0)));
    document.dispatchEvent(new CustomEvent('fulala:menu-updated', { detail: data }));
});

echo.channel('orders').listen('.order.updated', (e) => {
    if (!e._mp) return;
    const data = decode(Uint8Array.from(atob(e._mp), c => c.charCodeAt(0)));
    document.dispatchEvent(new CustomEvent('fulala:order-updated', { detail: data }));
});
