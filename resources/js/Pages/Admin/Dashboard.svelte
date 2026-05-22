<script>
    import AdminLayout from './Layout.svelte'
    let { stats = {} } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Dashboard</h1>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        {#each Object.entries(stats) as [key, value]}
        <div class="bg-white rounded-lg p-4 border border-fulala-orange">
            <p class="text-sm text-fulala-brown/60 capitalize">{key.replace(/_/g, ' ')}</p>
            <p class="text-3xl font-bold text-fulala-red">{value}</p>
        </div>
        {/each}
    </div>
</AdminLayout>
