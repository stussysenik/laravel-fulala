<script>
  import AdminLayout from './Layout.svelte'
  import { badge, tab } from '../../lib/variants'

  let { reservations = { data: [] } } = $props()
  let filter = $state('all')

  const statuses = ['all', 'pending', 'confirmed', 'seated', 'completed', 'cancelled', 'no_show']

  function statusVariant(s) {
    if (s === 'pending') return 'pending'
    if (s === 'confirmed') return 'confirmed'
    if (s === 'cancelled' || s === 'no_show') return 'cancelled'
    if (s === 'seated') return 'ready'
    if (s === 'completed') return 'completed'
    return 'default'
  }
</script>

<AdminLayout>
  <h1 class="f-display text-3xl text-#EF4136 mb-6">Reservations</h1>

  <div class="flex flex-wrap gap-2 mb-6">
    {#each statuses as f}
      <button class={tab({ state: filter === f ? 'active' : 'inactive' })}
              onclick={() => filter = f}>
        {f.replace('_',' ').replace(/\b\w/g, c => c.toUpperCase())}
      </button>
    {/each}
  </div>

  <div class="bg-white rd-lg border border-#F5F0EB overflow-hidden overflow-x-auto">
    <table class="w-full text-sm border-collapse">
      <thead>
        <tr class="bg-#FCEBDC">
          <th class="table-header">Guest</th>
          <th class="table-header">Phone</th>
          <th class="table-header text-center">Party</th>
          <th class="table-header">Date</th>
          <th class="table-header">Time</th>
          <th class="table-header">Table</th>
          <th class="table-header">Status</th>
          <th class="table-header">Notes</th>
        </tr>
      </thead>
      <tbody>
        {#each reservations.data.filter(r => filter === 'all' || r.status === filter) as r}
        <tr class="hover:bg-#FFF8F0 transition">
          <td class="table-cell fw600">{r.guest_name}</td>
          <td class="table-cell">{r.phone}</td>
          <td class="table-cell text-center">{r.party_size}</td>
          <td class="table-cell">{r.date}</td>
          <td class="table-cell">{r.time_slot}</td>
          <td class="table-cell">{r.table?.name || '—'}</td>
          <td class="table-cell">
            <span class={badge({ variant: statusVariant(r.status) })}>{r.status}</span>
          </td>
          <td class="table-cell text-#A8A29E">{r.notes || '—'}</td>
        </tr>
        {/each}
      </tbody>
    </table>
  </div>
</AdminLayout>
