<script>
    let { categories = [], layout = null } = $props()
</script>

<div class="min-h-screen bg-fulala-cream">
    <div class="max-w-6xl mx-auto px-4 py-8">
        {#each categories as category}
        <div class="mb-12">
            <h2 class="font-display text-3xl text-fulala-red mb-6">{category.name}</h2>
            <div class="grid md:grid-cols-2 gap-4">
                {#each category.menu_items as item}
                <div class="bg-white rounded-lg p-4 shadow-sm border border-fulala-orange">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-fulala-brown">
                                {item.name}
                                <span class="text-xs text-fulala-brown/40 ml-1">#{item.item_code || ''}</span>
                            </h3>
                            {#if item.description}<p class="text-sm text-fulala-brown/60 mt-1">{item.description}</p>{/if}
                        </div>
                        <span class="font-bold text-fulala-red text-lg ml-4">{item.price} Kč</span>
                    </div>
                    {#if item.dietary_tags?.length}
                    <div class="flex gap-1 mt-2">
                        {#each item.dietary_tags as tag}
                            <span class="text-[10px] px-2 py-0.5 bg-fulala-orange rounded-full text-fulala-brown/70">{tag}</span>
                        {/each}
                    </div>
                    {/if}
                </div>
                {/each}
            </div>
        </div>
        {/each}

        {#if categories.length === 0}
        <div class="text-center py-20 text-fulala-brown/40">
            <p class="font-display text-2xl">Menu not available</p>
        </div>
        {/if}
    </div>
</div>
