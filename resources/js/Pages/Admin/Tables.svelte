<script>
  import AdminLayout from './Layout.svelte'
  import { btn, badge, input } from '../../lib/variants'

  let { tables = [], floorPlans = [] } = $props()
  let addingTable = $state(false)
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <h1 class="f-display text-3xl text-#EF4136 m-0">Tables</h1>
    <button class={btn({ size: 'sm' })} onclick={() => addingTable = !addingTable}>
      {addingTable ? 'Cancel' : '+ Add Table'}
    </button>
  </div>

  {#if addingTable}
  <div class="bg-white rd-lg border border-#F5F0EB p-5 mb-6">
    <h3 class="text-base fw600 text-#5C3D2E mb-4">New Table</h3>
    <form method="post" action="/admin/tables" class="flex flex-wrap gap-3 items-end">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Name *</label><input class={input({ class: 'text-xs' })} name="name" required placeholder="e.g. T1" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Capacity *</label><input class={input({ class: 'text-xs w-16' })} type="number" name="capacity" required min="1" max="50" value="4" /></div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Shape</label>
        <select name="shape" class={input({ class: 'text-xs' })}>
          <option value="round">Round</option>
          <option value="square">Square</option>
          <option value="rectangle">Rectangle</option>
        </select>
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Floor Plan</label>
        <select name="floor_plan_id" class={input({ class: 'text-xs' })}>
          <option value="">None</option>
          {#each floorPlans as fp}<option value={fp.id}>{fp.name}</option>{/each}
        </select>
      </div>
      <button class={btn({ size: 'sm' })}>Save</button>
    </form>
  </div>
  {/if}

  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    {#each tables as table}
    <div class="bg-white rd-lg border border-#F5F0EB p-5 hover:shadow-md transition-shadow">
      <div class="flex justify-between items-center mb-2">
        <h3 class="text-base fw600 text-#5C3D2E">{table.name}</h3>
        <span class={badge({ variant: table.status === 'available' ? 'confirmed' : table.status === 'occupied' ? 'cancelled' : table.status === 'reserved' ? 'pending' : 'ready' })}>
          {table.status}
        </span>
      </div>
      <div class="text-sm text-#57534E/80">
        <p>Capacity: {table.capacity} seats</p>
        <p>Shape: {table.shape}</p>
        {#if table.floor_plan}<p>Plan: {table.floor_plan.name}</p>{/if}
      </div>
      {#if table.qr_code}
        <a href={table.qr_code.url} class="text-xs text-#EF4136 no-underline mt-2 inline-block">QR: {table.qr_code.code}</a>
      {/if}
    </div>
    {/each}
  </div>
</AdminLayout>
