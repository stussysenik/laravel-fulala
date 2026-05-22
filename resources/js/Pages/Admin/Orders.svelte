<script>
    import AdminLayout from './Layout.svelte'
    let { orders = { data: [] } } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Orders</h1>
    <div class="bg-white rounded-lg border border-fulala-orange overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-fulala-orange"><tr><th class="p-3 text-left">Order</th><th class="p-3 text-left">Status</th><th class="p-3 text-left">Total</th><th class="p-3 text-left">Date</th></tr></thead>
            <tbody>
                {#each orders.data as order}
                <tr class="border-t border-fulala-orange">
                    <td class="p-3">{order.order_number}</td>
                    <td class="p-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {order.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'}">{order.status}</span>
                    </td>
                    <td class="p-3">{order.total} Kč</td>
                    <td class="p-3 text-fulala-brown/60">{new Date(order.created_at).toLocaleDateString()}</td>
                </tr>
                {/each}
            </tbody>
        </table>
    </div>
</AdminLayout>
