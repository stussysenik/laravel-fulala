<script>
    let { flash = {} } = $props()
</script>

<div class="bg-fulala-cream min-h-screen">
    <div class="flex h-screen">
        <aside class="w-64 bg-white border-r border-fulala-orange p-6">
            <a href="/admin" class="font-display text-2xl text-fulala-red block mb-8">FULALA Admin</a>
            <nav class="space-y-1 text-sm">
                <a href="/admin" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown font-medium">Dashboard</a>
                <a href="/admin/menu" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">Menu</a>
                <a href="/admin/orders" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">Orders</a>
                <a href="/admin/reservations" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">Reservations</a>
                <a href="/admin/tables" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">Tables</a>
                <a href="/admin/floor-plans" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">Floor Plans</a>
                <a href="/admin/qr-codes" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">QR Codes</a>
                <a href="/admin/gallery" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">Gallery</a>
                <a href="/admin/settings" class="block px-3 py-2 rounded-lg hover:bg-fulala-orange text-fulala-brown">Settings</a>
            </nav>
            <form method="post" action="/admin/logout" class="mt-8">
                <button class="text-sm text-fulala-brown/60 hover:text-fulala-red">Logout</button>
            </form>
        </aside>
        <main class="flex-1 overflow-auto p-8">
            {@render children?.()}
        </main>
    </div>
</div>
