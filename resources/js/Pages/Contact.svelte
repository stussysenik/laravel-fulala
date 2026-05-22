<script>
    let { flash = {} } = $props()
</script>

<nav class="bg-white/90 backdrop-blur border-b border-fulala-orange sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="/" class="font-display text-2xl text-fulala-red">FULALA</a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="/menu" class="hover:text-fulala-red transition">Menu</a>
            <a href="/story" class="hover:text-fulala-red transition">Story</a>
            <a href="/gallery" class="hover:text-fulala-red transition">Gallery</a>
            <a href="/reservations" class="hover:text-fulala-red transition">Reservations</a>
            <a href="/contact" class="hover:text-fulala-red transition text-fulala-red">Contact</a>
        </div>
    </div>
</nav>

<main>
    <section class="max-w-4xl mx-auto px-4 py-16">
        <h1 class="font-display text-5xl text-fulala-red text-center mb-12">Contact</h1>
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <h2 class="font-display text-2xl text-fulala-brown mb-6">Visit Us</h2>
                <div class="space-y-4 text-fulala-brown/70">
                    <p><strong class="text-fulala-brown">Address:</strong><br>Kostečná 121/3<br>110 00 Prague 1</p>
                    <p><strong class="text-fulala-brown">Hours:</strong><br>Mon–Sun 11:00–22:00</p>
                    <p><strong class="text-fulala-brown">Phone:</strong><br>+420 123 456 789</p>
                    <p><strong class="text-fulala-brown">Email:</strong><br>ahoj@fulala.cz</p>
                </div>
            </div>
            <div>
                <h2 class="font-display text-2xl text-fulala-brown mb-6">Find Us</h2>
                <div class="bg-fulala-orange rounded-lg h-64 flex items-center justify-center text-fulala-brown/40">
                    Map
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="bg-fulala-brown text-white/80 py-8 text-sm">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <p>Kostečná 121/3, Prague 1 · Mon–Sun 11:00–22:00</p>
        <p class="mt-1">ahoj@fulala.cz</p>
    </div>
</footer>
