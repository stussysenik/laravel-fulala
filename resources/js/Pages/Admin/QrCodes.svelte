<script>
  import AdminLayout from './Layout.svelte'
  import { btn, input } from '../../lib/variants'

  let { qrCodes = [], tables = [] } = $props()
  let generating = $state(false)
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <h1 class="f-display text-3xl text-#EF4136 m-0">QR Codes</h1>
    <button class={btn({ size: 'sm' })} onclick={() => generating = !generating}>
      {generating ? 'Cancel' : '+ Generate QR'}
    </button>
  </div>

  {#if generating}
  <div class="bg-white rd-lg border border-#F5F0EB p-5 mb-6">
    <h3 class="text-base fw600 text-#5C3D2E mb-4">Generate New QR Code</h3>
    <form method="post" action="/admin/qr-codes" class="flex gap-3 items-end">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Type</label>
        <select name="type" class={input({ class: 'text-xs' })}>
          <option value="table_order">Table Order (QR → order page)</option>
          <option value="menu_view">Menu View (QR → menu)</option>
          <option value="reservation">Reservation (QR → book)</option>
        </select>
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Table (optional)</label>
        <select name="table_id" class={input({ class: 'text-xs' })}>
          <option value="">No table</option>
          {#each tables as t}<option value={t.id}>{t.name} ({t.capacity}p)</option>{/each}
        </select>
      </div>
      <button class={btn({ size: 'sm' })}>Generate</button>
    </form>
  </div>
  {/if}

  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    {#each qrCodes as qr}
    <div class="bg-white rd-lg border border-#F5F0EB p-5">
      <div class="flex justify-between items-start mb-3">
        <div>
          <p class="text-lg fw700 text-#5C3D2E">{qr.code}</p>
          <span class="bg-#FCEBDC text-#5C3D2E rd-md px-2 py-0.5 text-xs inline-block">{qr.type}</span>
        </div>
        <span class="text-2xl">📱</span>
      </div>
      {#if qr.table}
        <p class="text-sm text-#57534E/80 mb-2">Table: {qr.table.name} ({qr.table.capacity}p)</p>
      {/if}
      <a href={qr.url} target="_blank" class="text-sm text-#EF4136 no-underline break-all block mb-3 hover:underline">{qr.url}</a>
      <div class="bg-#FFF8F0 rd-md p-3 text-center mb-3 border border-#F5F0EB" style="min-height: 60px;">
        <p class="text-xs text-#A8A29E">QR Preview</p>
      </div>
      <button class={btn({ variant: 'outline', size: 'sm', class: 'w-full' })}
              onclick={() => window.open(qr.url, '_blank')}>Open Link</button>
    </div>
    {/each}
  </div>

  {#if qrCodes.length === 0}
    <div class="text-center py-16 text-#A8A29E">No QR codes generated yet</div>
  {/if}
</AdminLayout>
