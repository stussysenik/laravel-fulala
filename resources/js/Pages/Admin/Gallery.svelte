<script>
    import AdminLayout from './Layout.svelte'
    let { items = [] } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Gallery</h1>
    <div class="grid grid-cols-3 gap-4">
        {#each items as item}
        <div class="bg-white rounded-lg overflow-hidden border border-fulala-orange">
            <img src="{item.media?.url}" alt="{item.title}" class="w-full h-48 object-cover" />
            <div class="p-3 text-sm"><span class="text-xs text-fulala-brown/40">{item.category}</span></div>
        </div>
        {/each}
    </div>
</AdminLayout>
