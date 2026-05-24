<script>
  import { throttle } from '../effects'

  let { showPhone = true } = $props()

  let waitMin = $state(5)
  let waitMax = $state(15)
  let status = $state('steady')
  let activeOrders = $state(0)
  let loading = $state(true)
  let lastUpdated = $state('')

  const statusConfig = {
    quiet:  { label: 'Quiet',  color: 'text-emerald-600', bg: 'bg-emerald-50',   bar: 'bg-emerald-500' },
    steady: { label: 'Steady', color: 'text-amber-600',  bg: 'bg-amber-50',    bar: 'bg-amber-500' },
    busy:   { label: 'Busy',   color: 'text-red-600',    bg: 'bg-red-50',      bar: 'bg-red-500' },
  }

  const fetchTime = throttle(async () => {
    try {
      const res = await fetch('/api/waiting-time')
      if (!res.ok) return
      const data = await res.json()
      waitMin = data.estimated_wait_min
      waitMax = data.estimated_wait_max
      status = data.status
      activeOrders = data.active_orders
      lastUpdated = new Date(data.updated_at).toLocaleTimeString('cs-CZ', { hour:'2-digit', minute:'2-digit' })
      loading = false
    } catch (e) {
      loading = false
    }
  }, 15000)

  $effect(() => {
    fetchTime()
    const i = setInterval(fetchTime, 30000)
    return () => clearInterval(i)
  })

  const cfg = $derived(statusConfig[status] || statusConfig.steady)
  const waitDisplay = $derived(`${waitMin}–${waitMax} min`)
</script>

{#if !loading}
<div class="bg-white rd-lg border border-#F5F0EB p-4">
  <div class="flex items-center gap-2 mb-2">
    <span class="w-2 h-2 rd-full {cfg.bar} waiting-pulse"></span>
    <span class="text-xs fw600 {cfg.color} uppercase tracking-wider">{cfg.label}</span>
  </div>

  <div class="flex items-baseline gap-2">
    <span class="text-2xl fw700 text-#EF4136">{waitDisplay}</span>
    <span class="text-xs text-#A8A29E">estimated wait</span>
  </div>

  {#if activeOrders > 0}
    <p class="text-xs text-#57534E/60 mt-1">{activeOrders} active order{activeOrders !== 1 ? 's' : ''}</p>
  {/if}

  {#if showPhone}
    <div class="mt-3 pt-3 border-t border-#F5F0EB">
      <p class="text-xs text-#A8A29E">
        Call us: <a href="tel:+420123456789" class="text-#EF4136 no-underline fw600">+420 123 456 789</a>
      </p>
    </div>
  {/if}

  {#if lastUpdated}
    <p class="text-2xs text-#A8A29E/50 mt-2">Updated {lastUpdated}</p>
  {/if}
</div>
{/if}
