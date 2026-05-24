<script>
  import AdminLayout from './Layout.svelte'
  import { btn, badge } from '../../lib/variants'

  let { orders = { data: [] } } = $props()
  let activeTab = $state('all')
  let selectedOrder = $state(null)

  function statusBadge(status) {
    return badge({ variant: status in { pending:'pending', confirmed:'confirmed', preparing:'preparing', ready:'ready', served:'served', completed:'completed', cancelled:'cancelled' } ? status : 'default' })
  }

  const statusSteps = ['pending', 'confirmed', 'preparing', 'ready', 'served', 'completed']
  const tabs = ['all', 'active', 'pending', 'confirmed', 'preparing', 'ready', 'served', 'completed', 'cancelled']

  let filteredOrders = $derived(orders.data.filter(o => {
    if (activeTab === 'all') return true
    if (activeTab === 'active') return !['completed', 'cancelled'].includes(o.status)
    return o.status === activeTab
  }))

  function timeAgo(dateStr) {
    const diff = Math.floor((Date.now() - new Date(dateStr).getTime()) / 1000 / 60)
    if (diff < 1) return 'just now'
    if (diff < 60) return `${diff}m ago`
    const hours = Math.floor(diff / 60)
    if (hours < 24) return `${hours}h ${diff % 60}m ago`
    return `${Math.floor(hours / 24)}d ago`
  }

  function estimateWait(order) {
    const created = new Date(order.created_at)
    const now = Date.now()
    const elapsed = Math.floor((now - created.getTime()) / 1000 / 60)
    if (order.status === 'completed' || order.status === 'cancelled') return null
    if (order.status === 'ready') return 'Ready!'
    if (order.status === 'pending') return `~${Math.max(15 - elapsed, 5)}–${Math.max(25 - elapsed, 10)} min`
    if (order.status === 'confirmed') return `~${Math.max(10 - Math.max(elapsed - 5, 0), 3)}–${Math.max(20 - elapsed, 8)} min`
    if (order.status === 'preparing') return `~${Math.max(8 - Math.max(elapsed - 10, 0), 2)}–${Math.max(15 - elapsed, 5)} min`
    if (order.status === 'served') return 'Enjoy!'
    return null
  }

  async function updateStatus(orderId, newStatus) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content || ''
    await fetch(`/admin/orders/${orderId}/status`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
      body: JSON.stringify({ status: newStatus, _method: 'PATCH' }),
    })
    window.location.reload()
  }

  $effect(() => {
    const fn = (e) => window.location.reload()
    document.addEventListener('fulala:order-updated', fn)
    return () => document.removeEventListener('fulala:order-updated', fn)
  })
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <h1 class="f-display text-3xl text-#EF4136 m-0">Orders / KDS</h1>
    <div class="flex gap-3">
      <a href="/export/orders.csv" class={btn({ variant: 'outline', size: 'sm' })}>Export CSV</a>
      <a href="/live-menu" target="_blank" class={btn({ size: 'sm' })}>Live Display</a>
    </div>
  </div>

  <!-- Tabs -->
  <div class="flex flex-wrap gap-2 mb-6">
    {#each tabs as tab}
      <button
        class={activeTab === tab ? 'status-tab-active' : 'status-tab-inactive'}
        onclick={() => { activeTab = tab; selectedOrder = null }}
      >
        {tab.charAt(0).toUpperCase() + tab.slice(1)}
      </button>
    {/each}
  </div>

  <div class="flex flex-col lg:flex-row gap-5" style="align-items: flex-start;">
    <!-- Order list -->
    <div class="flex-1 w-full">
      {#if filteredOrders.length === 0}
        <div class="card-flat text-center py-12 text-#A8A29E">No orders in this status</div>
      {:else}
        <div class="flex flex-col gap-3">
          {#each filteredOrders as order}
          <div
            class={selectedOrder?.id === order.id ? 'kds-card-active' : 'kds-card'}
            onclick={() => selectedOrder = order}
          >
            <div class="flex justify-between items-center mb-2">
              <div class="flex items-center gap-2">
                <span class="text-base fw600 text-#1C1917">{order.order_number}</span>
                {#if order.table}<span class="text-xs text-#A8A29E">Table {order.table.name}</span>{/if}
                <span class="text-xs text-#A8A29E waiting-pulse">{timeAgo(order.created_at)}</span>
              </div>
              <div class="flex items-center gap-3">
                {#if estimateWait(order)}
                  <span class="text-xs fw600 text-#EF4136 bg-#FEE2E2 px-2 py-0.5 rd-md waiting-pulse">{estimateWait(order)}</span>
                {/if}
                <span class={statusBadge(order.status)}>{order.status}</span>
                <span class="text-base fw700 text-#EF4136">{order.total} Kč</span>
              </div>
            </div>
            {#if order.items?.length}
            <div class="text-sm text-#57534E/80 mt-1">
              {order.items.map(i => `${i.quantity}x ${i.name}`).join(', ')}
            </div>
            {/if}
            <div class="text-xs text-#A8A29E/70 mt-2">
              {new Date(order.created_at).toLocaleString()}
              {#if order.customer_name} · {order.customer_name}{/if}
            </div>
          </div>
          {/each}
        </div>
      {/if}
    </div>

    <!-- Order detail / KDS -->
    {#if selectedOrder}
    <div class="card-flat w-full lg:w-96 flex-shrink-0" style="position: sticky; top: 1rem;">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg fw600 text-#1C1917">{selectedOrder.order_number}</h2>
        <span class={statusBadge(selectedOrder.status)}>{selectedOrder.status}</span>
      </div>

      <div class="flex flex-col gap-1 pb-4 mb-4 border-b border-#F5F0EB">
        {#if selectedOrder.customer_name}
          <p class="text-sm text-#5C3D2E"><span class="fw600">Guest:</span> {selectedOrder.customer_name}</p>
        {/if}
        {#if selectedOrder.customer_phone}
          <p class="text-sm text-#5C3D2E"><span class="fw600">Phone:</span> {selectedOrder.customer_phone}</p>
        {/if}
        {#if selectedOrder.table}
          <p class="text-sm text-#5C3D2E"><span class="fw600">Table:</span> {selectedOrder.table.name}</p>
        {/if}
        {#if selectedOrder.notes}
          <p class="text-sm text-#EF4136"><span class="fw600">Notes:</span> {selectedOrder.notes}</p>
        {/if}
      </div>

      <div class="mb-4">
        <h3 class="text-xs fw600 text-#A8A29E mb-2 uppercase tracking-wider">Items</h3>
        {#each selectedOrder.items || [] as item}
        <div class="flex justify-between py-2 border-t border-#F5F0EB text-sm">
          <span>{item.quantity}x {item.name}</span>
          <span class="fw600">{item.unit_price * item.quantity} Kč</span>
        </div>
        {/each}
        <div class="flex justify-between py-3 border-t border-#5C3D2E/20 fw700 text-base">
          <span>Total</span>
          <span class="text-#EF4136">{selectedOrder.total} Kč</span>
        </div>
      </div>

      <div>
        <h3 class="text-xs fw600 text-#A8A29E mb-3 uppercase tracking-wider">Update Status</h3>
        <div class="flex flex-col gap-1.5">
          {#each statusSteps as step}
            {#if selectedOrder.status !== step && selectedOrder.status !== 'completed' && selectedOrder.status !== 'cancelled'}
            <button
              class="border-none bg-#FCEBDC text-#5C3D2E rd-md px-4 py-2.5 text-sm cursor-pointer fw500 hover:bg-#EF4136 hover:text-white transition-all w-full"
              onclick={() => updateStatus(selectedOrder.id, step)}
            >
              → {step.charAt(0).toUpperCase() + step.slice(1)}
            </button>
            {/if}
          {/each}
          {#if selectedOrder.status !== 'cancelled' && selectedOrder.status !== 'completed'}
          <button
            class="border-none bg-red-50 text-red-800 rd-md px-4 py-2.5 text-sm cursor-pointer fw500 hover:bg-red-500 hover:text-white transition-all w-full mt-2"
            onclick={() => updateStatus(selectedOrder.id, 'cancelled')}
          >
            ✕ Cancel Order
          </button>
          {/if}
        </div>
      </div>
    </div>
    {/if}
  </div>
</AdminLayout>
