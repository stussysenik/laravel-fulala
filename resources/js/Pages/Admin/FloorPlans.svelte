<script>
    import AdminLayout from './Layout.svelte'
    let { floorPlans = [] } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Floor Plans</h1>
    {#each floorPlans as plan}
    <div class="bg-white rounded-lg p-4 border border-fulala-orange mb-4">
        <h3 class="font-semibold text-fulala-brown">{plan.name}</h3>
        <p class="text-sm text-fulala-brown/60">{plan.width}x{plan.height} · {plan.tables?.length || 0} tables</p>
    </div>
    {/each}
</AdminLayout>
