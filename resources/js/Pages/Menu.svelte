<script>
    let { categories = [], layout = 'standard-list' } = $props()
</script>

<nav class="bg-white/90 backdrop-blur border-b border-fulala-orange sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="/" class="font-display text-2xl text-fulala-red">FULALA</a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="/menu" class="hover:text-fulala-red transition text-fulala-red">Menu</a>
            <a href="/story" class="hover:text-fulala-red transition">Story</a>
            <a href="/gallery" class="hover:text-fulala-red transition">Gallery</a>
            <a href="/reservations" class="hover:text-fulala-red transition">Reservations</a>
            <a href="/contact" class="hover:text-fulala-red transition">Contact</a>
        </div>
    </div>
</nav>

<main>
    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="font-display text-5xl text-fulala-red text-center mb-12">Our Menu</h1>

        {#if categories.length === 0}
            <p class="text-center text-fulala-brown/60">Menu coming soon.</p>
        {:else}
            {#each categories as category}
            <div class="mb-16">
                <h2 class="font-display text-3xl text-fulala-brown mb-2">{category.name}</h2>
                {#if category.name_local}<p class="text-fulala-red text-sm mb-6">{category.name_local}</p>{/if}
                <div class="divide-y divide-fulala-orange">
                    {#each category.menu_items as item}
                    <div class="py-4 flex justify-between items-start gap-4">
                        <div>
                            <h3 class="font-semibold text-fulala-brown">
                                {item.name}
                                {#if item.item_code}<span class="text-xs text-fulala-brown/40 ml-2">#{item.item_code}</span>{/if}
                            </h3>
                            {#if item.description}<p class="text-sm text-fulala-brown/60 mt-1">{item.description}</p>{/if}
                            {#if item.dietary_tags?.length}
                                <div class="flex gap-1 mt-2">
                                    {#each item.dietary_tags as tag}
                                        <span class="text-[10px] px-2 py-0.5 bg-fulala-orange rounded-full text-fulala-brown/70">{tag}</span>
                                    {/each}
                                </div>
                            {/if}
                        </div>
                        <span class="font-semibold text-fulala-red whitespace-nowrap">{item.price} Kč</span>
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
