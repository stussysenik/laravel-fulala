<script>
  import WaitingTime from '../../Components/WaitingTime.svelte'

  let { categories = [], cart = null, flash = {} } = $props()
  let tableCode = $state(new URLSearchParams(window.location.search).get('code') || '')
  let customerName = $state('')
  let customerPhone = $state('')
  let orderNotes = $state('')
  let submitted = $state(false)

  let localItems = $state([])
  $effect(() => { if (cart) localItems = cart.items || [] })

  let total = $derived(localItems.reduce((s,i) => s + i.unit_price * i.quantity, 0))

  async function addItem(menuItem) {
    localItems = localItems.map(i =>
      i.name === menuItem.name ? { ...i, quantity: i.quantity + 1 } : i
    )
    if (!localItems.find(i => i.name === menuItem.name)) {
      localItems = [...localItems, { menuItemId: menuItem.id, name: menuItem.name, price: menuItem.price, unit_price: menuItem.price, quantity: 1 }]
    }
    const token = document.querySelector('meta[name="csrf-token"]')?.content || ''
    await fetch('/cart/add', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
      body: JSON.stringify({ menu_item_id: menuItem.id, quantity: 1 }),
    })
  }

  function removeItem(idx) {
    localItems = localItems.filter((_,i) => i !== idx)
  }

  async function submitOrder(e) {
    e.preventDefault()
    const token = document.querySelector('meta[name="csrf-token"]')?.content || ''
    await fetch('/cart/submit', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
      body: JSON.stringify({ table_id: tableCode || null, customer_name: customerName, customer_phone: customerPhone, notes: orderNotes }),
    })
    localItems = []
    submitted = true
    setTimeout(() => submitted = false, 6000)
  }
</script>

<div class="min-h-screen bg-#FFF8F0">
  <div class="bg-#EF4136 text-white px-4 py-3 flex justify-between items-center no-print">
    <h1 class="f-display text-2xl m-0">FULALA</h1>
    <div class="flex items-center gap-3">
      {#if tableCode}
        <span class="text-xs text-white/80 bg-white/20 rd-md px-3 py-1">Table: {tableCode}</span>
      {/if}
      <span class="text-sm text-white/90">QR Order</span>
    </div>
  </div>

  {#if submitted}
    <div class="container-main py-16 text-center">
      <div class="card-flat max-w-sm mx-auto py-10">
        <p class="f-display text-4xl text-#EF4136 mb-4">✓</p>
        <h2 class="text-2xl fw600 text-#1C1917 mb-3">Order Placed!</h2>
        <p class="text-sm text-#57534E/80 mb-4">Your order has been sent to the kitchen. We'll bring it to your table shortly.</p>
        <p class="text-sm text-#A8A29E mb-5">Total: <strong class="text-#EF4136 text-lg">{total} Kč</strong></p>
        <button class="btn-primary" onclick={() => submitted = false}>Order More</button>
      </div>
    </div>
  {:else}
    <div class="container-main py-6">
      <div class="flex flex-col lg:flex-row gap-5" style="align-items: flex-start;">
        <div class="flex-1">
          <h2 class="f-display text-2xl text-#EF4136 mb-6">Menu</h2>

          {#if categories.length === 0}
            <p class="text-#A8A29E py-10">Menu is currently unavailable.</p>
          {:else}
            {#each categories as category}
            <div class="mb-6">
              <h3 class="text-lg fw600 text-#5C3D2E mb-4">{category.name}</h3>
              <div class="flex flex-col gap-2">
                {#each category.menu_items as item}
                <div class="bg-white rd-lg p-4 border border-#F5F0EB shadow-sm">
                  <div class="flex justify-between items-start gap-3">
                    {#if item.image_url}
                      <img src={item.image_url} alt={item.name} class="w-16 h-16 rd-md object-cover flex-shrink-0" loading="lazy" />
                    {/if}
                    <div class="flex-1">
                      <div class="flex items-center gap-2 mb-1">
                        <span class="fw600 text-#1C1917 text-sm">{item.name}</span>
                        {#if item.item_code}<span class="text-xs text-#A8A29E">#{item.item_code}</span>{/if}
                      </div>
                      {#if item.description}<p class="text-xs text-#57534E/70 mb-1">{item.description}</p>{/if}
                      <div class="flex gap-2 items-center mt-1 flex-wrap">
                        <span class="text-base fw700 text-#EF4136">{item.price} Kč</span>
                        {#if item.is_gluten_free}<span class="text-xs bg-emerald-50 text-emerald-700 rd-md px-1.5 py-0.5">GF</span>{/if}
                        {#each item.allergen_codes || [] as code}<span class="text-xs bg-amber-50 text-amber-700 rd-full px-1.5 py-0.5 fw600">{code}</span>{/each}
                        {#each item.dietary_tags || [] as tag}<span class="text-xs bg-#FCEBDC text-#5C3D2E rd-md px-1.5 py-0.5">{tag}</span>{/each}
                      </div>
                    </div>
                    <button class="border-none bg-#EF4136 text-white rd-md px-4 py-2 text-sm fw600 cursor-pointer hover:bg-#C62828 transition ml-3 flex-shrink-0"
                            onclick={() => addItem(item)}>+</button>
                  </div>
                </div>
                {/each}
              </div>
            </div>
            {/each}
          {/if}
        </div>

        <div class="w-full lg:w-96 flex-shrink-0" style="position: sticky; top: 1rem;">
          <div class="flex flex-col gap-4">
            <WaitingTime showPhone={false} />
            <div class="card-flat">
            <h2 class="f-display text-2xl text-#EF4136 mb-4">Your Order</h2>

            {#if localItems.length === 0}
              <p class="text-#A8A29E text-xs text-center py-8">Tap + to add items</p>
            {:else}
              <div class="border-b border-#F5F0EB">
                {#each localItems as item, idx}
                <div class="flex justify-between items-center py-2.5 border-t border-#F5F0EB">
                  <div class="flex-1">
                    <p class="text-sm text-#1C1917 fw600">{item.quantity}x {item.name}</p>
                    <p class="text-xs text-#57534E">{item.unit_price * item.quantity} Kč</p>
                  </div>
                  <button class="border-none bg-transparent text-#EF4136 text-sm cursor-pointer hover:opacity-70 p-1"
                          onclick={() => removeItem(idx)}>✕</button>
                </div>
                {/each}
              </div>

              <div class="flex justify-between items-center py-3 text-base fw700">
                <span class="text-#1C1917">Total</span>
                <span class="text-#EF4136">{total} Kč</span>
              </div>

              <form onsubmit={submitOrder} class="flex flex-col gap-2.5 mt-2">
                <input class="input-field" type="text" placeholder="Your name" bind:value={customerName} />
                <input class="input-field" type="tel" placeholder="Phone (optional)" bind:value={customerPhone} />
                <textarea class="input-field" rows="2" placeholder="Notes (allergies, etc.)" bind:value={orderNotes}></textarea>
                <button type="submit" class="btn-primary w-full">Place Order</button>
              </form>
            {/if}
          </div>
          </div>
        </div>
      </div>
    </div>
  {/if}
</div>
