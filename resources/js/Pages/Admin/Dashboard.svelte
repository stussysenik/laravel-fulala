<script>
  import AdminLayout from './Layout.svelte'
  import WaitingTime from '../../Components/WaitingTime.svelte'
  import { btn } from '../../lib/variants'
  let { stats = {} } = $props()
  let time = $state(new Date().toLocaleTimeString('cs-CZ', { hour:'2-digit', minute:'2-digit' }))
  $effect(() => { const i = setInterval(() => time = new Date().toLocaleTimeString('cs-CZ', { hour:'2-digit', minute:'2-digit' }), 10000); return () => clearInterval(i) })

  const statCards = [
    { key: 'orders_today',     label: 'Orders Today',     icon: '📦' },
    { key: 'pending_orders',   label: 'Pending Orders',   icon: '⏳' },
    { key: 'reservations_today', label: 'Reservations',   icon: '📅' },
    { key: 'active_tables',    label: 'Active Tables',    icon: '🪑' },
    { key: 'menu_items',       label: 'Menu Items',       icon: '📋' },
  ]
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
      <h1 class="f-display text-3xl text-#EF4136 mb-1">Dashboard</h1>
      <p class="text-sm text-#A8A29E">{new Date().toLocaleDateString('en-GB', { weekday:'long', day:'numeric', month:'long', year:'numeric' })} · {time}</p>
    </div>
    <div class="flex gap-3">
      <a href="/live-menu" target="_blank" class={btn({ variant: 'outline', size: 'sm' })}>Live Display</a>
      <a href="/order" class={btn({ size: 'sm' })}>QR Order Page</a>
    </div>
  </div>

  <div class="pos-grid mb-8">
    {#each statCards as card}
    <div class="card-flat text-center">
      <p class="text-3xl mb-3">{card.icon}</p>
      <p class="text-3xl fw700 text-#EF4136 mb-1">{stats[card.key] || 0}</p>
      <p class="text-xs text-#A8A29E">{card.label}</p>
    </div>
    {/each}
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="card-flat">
      <h3 class="fw600 text-#5C3D2E text-sm mb-4 uppercase tracking-wider">Live Wait Time</h3>
      <WaitingTime showPhone={true} />
    </div>
    <div class="card-flat">
      <h3 class="fw600 text-#5C3D2E text-sm mb-4 uppercase tracking-wider">Quick Actions</h3>
      <div class="flex flex-col gap-2">
        <a href="/admin/orders" class="text-sm text-#EF4136 no-underline hover:underline">View pending orders →</a>
        <a href="/admin/menu" class="text-sm text-#EF4136 no-underline hover:underline">Update menu items →</a>
        <a href="/admin/qr-codes" class="text-sm text-#EF4136 no-underline hover:underline">Generate QR codes →</a>
        <a href="/export/menu.csv" class="text-sm text-#EF4136 no-underline hover:underline">Export menu CSV →</a>
        <a href="/export/orders.csv" class="text-sm text-#EF4136 no-underline hover:underline">Export orders CSV →</a>
        <a href="/export/menu.pdf" class="text-sm text-#EF4136 no-underline hover:underline" target="_blank">Download menu PDF →</a>
      </div>
    </div>
    <div class="card-flat">
      <h3 class="fw600 text-#5C3D2E text-sm mb-4 uppercase tracking-wider">Live Displays</h3>
      <div class="flex flex-col gap-2">
        <a href="/live-menu" target="_blank" class="text-sm text-#57534E no-underline hover:text-#EF4136 transition">← Full Menu Display</a>
        <a href="/tv/dumplings" target="_blank" class="text-sm text-#57534E no-underline hover:text-#EF4136 transition">← Dumplings TV</a>
        <a href="/tv/noodles" target="_blank" class="text-sm text-#57534E no-underline hover:text-#EF4136 transition">← Noodles TV</a>
        <a href="/tv/info" target="_blank" class="text-sm text-#57534E no-underline hover:text-#EF4136 transition">← Daily Specials TV</a>
      </div>
    </div>
    <div class="card-flat">
      <h3 class="fw600 text-#5C3D2E text-sm mb-4 uppercase tracking-wider">System</h3>
      <div class="flex flex-col gap-2 text-sm">
        <p class="text-xs text-#A8A29E mb-1">State Machines</p>
        <span class="badge-confirmed">Order: 7 states</span>
        <span class="badge-pending">Reservation: 6 states</span>
        <p class="text-xs text-#A8A29E mt-3 mb-1">WebSocket</p>
        <span class="badge-ready">Reverb active</span>
      </div>
    </div>
  </div>
</AdminLayout>
