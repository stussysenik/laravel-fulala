<script>
    let { featured = [] } = $props()
</script>

<div class="min-h-screen bg-fulala-cream p-8">
    <h1 class="font-display text-5xl text-fulala-red text-center mb-8">Today's Specials</h1>
    <div class="max-w-3xl mx-auto">
        {#each featured as item}
        <div class="bg-white rounded-lg p-8 mb-4 shadow-sm border-l-4 border-fulala-red">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-semibold text-fulala-brown">{item.name}</h3>
                    {#if item.description}<p class="text-fulala-brown/60 mt-2">{item.description}</p>{/if}
                </div>
                <span class="text-3xl font-bold text-fulala-red">{item.price} Kč</span>
            </div>
        </div>
        {/each}
    </div>
</div>
