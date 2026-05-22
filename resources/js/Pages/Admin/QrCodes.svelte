<script>
    import AdminLayout from './Layout.svelte'
    let { qrCodes = [], tables = [] } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">QR Codes</h1>
    <div class="grid grid-cols-3 gap-4">
        {#each qrCodes as qr}
        <div class="bg-white rounded-lg p-4 border border-fulala-orange">
            <p class="font-mono text-sm font-semibold">{qr.code}</p>
            <p class="text-xs text-fulala-brown/60">{qr.type} · {qr.table?.name || 'N/A'}</p>
            <a href="{qr.url}" target="_blank" class="text-fulala-red text-xs">{qr.url}</a>
        </div>
        {/each}
    </div>
</AdminLayout>
