<script>
    import AdminLayout from './Layout.svelte'
    let { categories = [] } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Menu Items</h1>
    <div class="space-y-6">
        {#each categories as category}
        <div class="bg-white rounded-lg p-4 border border-fulala-orange">
            <h2 class="font-semibold text-fulala-brown mb-3">{category.name}</h2>
            <div class="divide-y divide-fulala-orange">
                {#each category.menu_items as item}
                <div class="py-2 flex justify-between items-center text-sm">
                    <span>{item.name} - <span class="text-fulala-red">{item.price} Kč</span></span>
                    <span class="text-xs text-fulala-brown/40">{item.is_available ? 'Available' : 'Off'}</span>
                </div>
                {/each}
            </div>
        </div>
        {/each}
    </div>
</AdminLayout>
