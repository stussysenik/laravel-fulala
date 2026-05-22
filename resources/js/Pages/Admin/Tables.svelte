<script>
    import AdminLayout from './Layout.svelte'
    let { tables = [], floorPlans = [] } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Tables</h1>
    <div class="grid grid-cols-3 gap-4">
        {#each tables as table}
        <div class="bg-white rounded-lg p-4 border border-fulala-orange">
            <h3 class="font-semibold text-fulala-brown">{table.name}</h3>
            <p class="text-sm text-fulala-brown/60">Capacity: {table.capacity} · Shape: {table.shape}</p>
        </div>
        {/each}
    </div>
</AdminLayout>
