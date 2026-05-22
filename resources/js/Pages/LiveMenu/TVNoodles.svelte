<script>
    let { items = [] } = $props()
</script>

<div class="min-h-screen bg-fulala-brown text-white p-8">
    <h1 class="font-display text-6xl text-center mb-8">Noodles</h1>
    <div class="max-w-4xl mx-auto grid gap-4">
        {#each items as item}
        <div class="bg-white/10 backdrop-blur rounded-lg p-6 flex justify-between items-center">
            <div>
                <h3 class="text-3xl font-semibold">{item.name}</h3>
                {#if item.description}<p class="text-white/70 mt-1">{item.description}</p>{/if}
            </div>
            <span class="text-4xl font-bold">{item.price} Kč</span>
        </div>
        {/each}
    </div>
</div>
