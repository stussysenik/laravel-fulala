<script>
  import AdminLayout from './Layout.svelte'
  import { btn, input } from '../../lib/variants'

  let { floorPlans = [] } = $props()
  let adding = $state(false)
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <h1 class="f-display text-3xl text-#EF4136 m-0">Floor Plans</h1>
    <button class={btn({ size: 'sm' })} onclick={() => adding = !adding}>
      {adding ? 'Cancel' : '+ New Plan'}
    </button>
  </div>

  {#if adding}
  <div class="bg-white rd-lg border border-#F5F0EB p-5 mb-6">
    <h3 class="text-base fw600 text-#5C3D2E mb-4">New Floor Plan</h3>
    <form method="post" action="/admin/floor-plans" class="flex gap-3 items-end">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Name</label><input class={input({ class: 'text-xs' })} name="name" required placeholder="Main Hall" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Width (px)</label><input class={input({ class: 'text-xs w-20' })} type="number" name="width" value="1200" min="400" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Height (px)</label><input class={input({ class: 'text-xs w-20' })} type="number" name="height" value="800" min="400" /></div>
      <button class={btn({ size: 'sm' })}>Create</button>
    </form>
  </div>
  {/if}

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    {#each floorPlans as plan}
    <div class="bg-white rd-lg border border-#F5F0EB p-5">
      <h3 class="text-lg fw600 text-#5C3D2E mb-4">{plan.name}</h3>
      <div class="bg-#FFF8F0 rd-md p-4 mb-4 border border-#F5F0EB" style="min-height: 180px;">
        <p class="text-xs text-#A8A29E mb-3">Canvas ({plan.width}x{plan.height}px)</p>
        {#if plan.tables?.length}
          <div class="flex flex-wrap gap-2">
            {#each plan.tables as table}
            <div class="bg-white rd-md border border-#F5F0EB px-3 py-1.5 text-xs fw600 text-#5C3D2E shadow-sm
              {table.shape === 'round' ? 'rd-full' : ''}"
              style="min-width: {Math.max(40, table.capacity * 14)}px; display: flex; align-items: center; justify-content: center;">
              {table.name}
            </div>
            {/each}
          </div>
        {/if}
      </div>
      <p class="text-sm text-#57534E/80">{plan.tables?.length || 0} tables · {plan.width}×{plan.height}px</p>
    </div>
    {/each}
  </div>
</AdminLayout>
