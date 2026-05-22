<script>
    let { items = {} } = $props()
</script>

<nav class="bg-white/90 backdrop-blur border-b border-fulala-orange sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="/" class="font-display text-2xl text-fulala-red">FULALA</a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="/menu" class="hover:text-fulala-red transition">Menu</a>
            <a href="/story" class="hover:text-fulala-red transition">Story</a>
            <a href="/gallery" class="hover:text-fulala-red transition text-fulala-red">Gallery</a>
            <a href="/reservations" class="hover:text-fulala-red transition">Reservations</a>
            <a href="/contact" class="hover:text-fulala-red transition">Contact</a>
        </div>
    </div>
</nav>

<main>
    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="font-display text-5xl text-fulala-red text-center mb-12">Gallery</h1>

        {#if Object.keys(items).length === 0}
            <p class="text-center text-fulala-brown/60">Gallery coming soon.</p>
        {:else}
            {#each Object.entries(items) as [category, categoryItems]}
            <div class="mb-12">
                <h2 class="font-display text-2xl text-fulala-brown mb-6 capitalize">{category}</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    {#each categoryItems as item}
                    <div class="group relative rounded-lg overflow-hidden">
                        <img src="{item.media?.url}" alt="{item.title}" class="w-full h-64 object-cover group-hover:scale-105 transition duration-300" />
                        {#if item.title}
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                            <p class="text-white text-sm">{item.title}</p>
                        </div>
                        {/if}
                    </div>
                    {/each}
                </div>
            </div>
            {/each}
        {/if}
    </section>
</main>

<footer class="bg-fulala-brown text-white/80 py-8 text-sm">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <p>Kostečná 121/3, Prague 1 · Mon–Sun 11:00–22:00</p>
        <p class="mt-1">ahoj@fulala.cz</p>
    </div>
</footer>
