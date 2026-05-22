<script>
    let { content = { sections: [] } } = $props()
</script>

<nav class="bg-white/90 backdrop-blur border-b border-fulala-orange sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="/" class="font-display text-2xl text-fulala-red">FULALA</a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="/menu" class="hover:text-fulala-red transition">Menu</a>
            <a href="/story" class="hover:text-fulala-red transition text-fulala-red">Story</a>
            <a href="/gallery" class="hover:text-fulala-red transition">Gallery</a>
            <a href="/reservations" class="hover:text-fulala-red transition">Reservations</a>
            <a href="/contact" class="hover:text-fulala-red transition">Contact</a>
        </div>
    </div>
</nav>

<main>
    <section class="max-w-3xl mx-auto px-4 py-16">
        <h1 class="font-display text-5xl text-fulala-red text-center mb-12">Our Story</h1>
        <div class="space-y-8">
            {#each content.sections as section, i}
            <div class="flex flex-col md:flex-row gap-8 items-center {i % 2 ? 'md:flex-row-reverse' : ''}">
                <div class="flex-1">
                    <h2 class="font-display text-2xl text-fulala-brown mb-4">{section.title || ''}</h2>
                    <p class="text-fulala-brown/70 leading-relaxed">{section.body || ''}</p>
                </div>
                {#if section.image}
                <div class="flex-1">
                    <img src="{section.image}" alt="{section.title}" class="rounded-lg w-full h-64 object-cover" />
                </div>
                {/if}
            </div>
            {/each}
        </div>
        {#if content.sections.length === 0}
            <p class="text-center text-fulala-brown/60">Our story is being written...</p>
        {/if}
    </section>
</main>

<footer class="bg-fulala-brown text-white/80 py-8 text-sm">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <p>Kostečná 121/3, Prague 1 · Mon–Sun 11:00–22:00</p>
        <p class="mt-1">ahoj@fulala.cz</p>
    </div>
</footer>
