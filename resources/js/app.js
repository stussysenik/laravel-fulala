import { createInertiaApp } from '@inertiajs/svelte'
import { mount } from 'svelte'
import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import { decode } from '@msgpack/msgpack'
import { setConvexEnabled } from './lib/data-service'
import 'virtual:uno.css'

// ── WebSocket (Reverb) ──
window.Pusher = Pusher
const echo = new Echo({
    broadcaster: 'reverb',
    key: 'fulala-key',
    wsHost: window.location.hostname,
    wsPort: 8080,
    wssPort: 8080,
    forceTLS: false,
    enabledTransports: ['ws'],
})

echo.channel('menu').listen('.menu.updated', (e) => {
    if (!e._mp) return
    const data = decode(Uint8Array.from(atob(e._mp), c => c.charCodeAt(0)))
    document.dispatchEvent(new CustomEvent('fulala:menu-updated', { detail: data }))
})

echo.channel('orders').listen('.order.updated', (e) => {
    if (!e._mp) return
    const data = decode(Uint8Array.from(atob(e._mp), c => c.charCodeAt(0)))
    document.dispatchEvent(new CustomEvent('fulala:order-updated', { detail: data }))
})

// ── Inertia + Svelte ──
createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.svelte', { eager: true })
        return pages[`./Pages/${name}.svelte`]
    },
    setup({ el, App, props }) {
        if (props?.initialPage?.props?.convex?.enabled) {
            setConvexEnabled(true)
        }
        mount(App, { target: el, props })
    },
})
