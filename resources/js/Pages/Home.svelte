<script>
    let { featured = [], settings = {}, flash = {} } = $props()
</script>

<nav class="bg-white/90 backdrop-blur border-b border-fulala-orange sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="/" class="font-display text-2xl text-fulala-red">FULALA</a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="/menu" class="hover:text-fulala-red transition">Menu</a>
            <a href="/story" class="hover:text-fulala-red transition">Story</a>
            <a href="/gallery" class="hover:text-fulala-red transition">Gallery</a>
            <a href="/reservations" class="hover:text-fulala-red transition">Reservations</a>
            <a href="/contact" class="hover:text-fulala-red transition">Contact</a>
        </div>
    </div>
</nav>

<main>
    <section class="min-h-[80vh] flex items-center justify-center bg-gradient-to-b from-fulala-orange to-fulala-cream">
        <div class="text-center px-4">
            <h1 class="font-display text-7xl md:text-9xl text-fulala-red mb-4">
                {settings.hero_title || 'FULALA'}
            </h1>
            <p class="text-xl md:text-2xl text-fulala-brown/70 mb-8">
                {settings.hero_subtitle || 'Old School New Soul'}
            </p>
            <p class="text-fulala-brown/60 max-w-md mx-auto">
                Fresh noodles, dumplings & snacks in Prague's Old Town.
            </p>
            <div class="mt-8 flex gap-4 justify-center">
                <a href="/menu" class="px-6 py-3 bg-fulala-red text-white rounded-full font-medium hover:bg-fulala-red/90 transition">View Menu</a>
                <a href="/reservations" class="px-6 py-3 border-2 border-fulala-red text-fulala-red rounded-full font-medium hover:bg-fulala-red hover:text-white transition">Reserve</a>
            </div>
        </div>
    </section>

    {#if featured.length > 0}
    <section class="max-w-6xl mx-auto px-4 py-16">
        <h2 class="font-display text-3xl text-center text-fulala-red mb-8">Gallery</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            {#each featured.slice(0, 4) as item}
                <img src="{item.media?.url}" alt="{item.title}" class="rounded-lg w-full h-48 object-cover" />
            {/each}
        </div>
    </section>
    {/if}
</main>

<footer class="bg-fulala-brown text-white/80 py-8 mt-16 text-sm">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <p>{settings.address || 'Kostečná 121/3, Prague 1'} · {settings.hours || 'Mon–Sun 11:00–22:00'}</p>
        <p class="mt-1">{settings.email || 'ahoj@fulala.cz'}</p>
    </div>
</footer>

{#if flash.success}
<div class="fixed top-20 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-[60]">
    {flash.success}
</div>
{/if}
