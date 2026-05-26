<script>
  import { router } from '@inertiajs/core'

  let { categories = [], layout = null } = $props()
  let time = $state(new Date().toLocaleTimeString('cs-CZ', { hour:'2-digit', minute:'2-digit' }))
  $effect(() => { const i = setInterval(() => time = new Date().toLocaleTimeString('cs-CZ', { hour:'2-digit', minute:'2-digit' }), 30000); return () => clearInterval(i) })

  $effect(() => {
    const fn = () => router.reload({ only: ['categories'], preserveState: true, preserveScroll: true })
    document.addEventListener('fulala:menu-updated', fn)
    return () => document.removeEventListener('fulala:menu-updated', fn)
  })
</script>

<div class="min-h-screen bg-#3E2723 overflow-hidden flex flex-col">
  <div class="bg-#EF4136 text-white px-6 py-3 flex justify-between items-center flex-shrink-0">
    <h1 class="f-display text-2xl m-0 tracking-tight">FULALA</h1>
    <span class="text-2xl fw600 font-mono">{time}</span>
  </div>

  <div class="flex flex-1" style="height: calc(100vh - 52px);">
    <aside class="w-56 bg-#2D1B15 text-white/80 px-4 py-5 overflow-y-auto flex-shrink-0 hidden lg:block">
      <h2 class="text-xs fw600 text-white/40 mb-4 uppercase tracking-widest">Menu</h2>
      {#each categories as cat, i}
        <a href="#cat-{i}" class="block no-underline text-white/70 text-sm py-2 px-3 rd-md hover:bg-white/8 transition mb-1">
          {cat.name}
          <span class="float-right text-white/30 text-xs">{cat.menu_items.length}</span>
        </a>
      {/each}
    </aside>

    <main class="flex-1 overflow-y-auto p-6">
      {#if categories.length === 0}
        <div class="flex items-center justify-center h-full text-white/20">
          <p class="f-display text-3xl">Menu Not Available</p>
        </div>
      {:else}
        {#each categories as cat, i}
        <section id="cat-{i}" class="mb-8">
          <div class="flex items-center gap-3 mb-4">
            <h2 class="f-display text-2xl text-#EF4136 m-0">{cat.name}</h2>
            <div class="flex-1 border-t border-white/10"></div>
          </div>
          {#if cat.name_local}
            <p class="text-sm text-white/30 mb-4">{cat.name_local}</p>
          {/if}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            {#each cat.menu_items as item}
            <div class="bg-white/95 rd-lg p-4 border border-transparent hover:border-#EF4136/20 transition">
              <div class="flex gap-3">
                {#if item.image_url}
                  <img src={item.image_url} alt={item.name} class="w-20 h-20 rd-md object-cover flex-shrink-0" loading="lazy" />
                {/if}
                <div class="flex-1 flex justify-between items-start">
                  <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                      <span class="text-base fw600 text-#1C1917">{item.name}</span>
                      <span class="text-xs text-#A8A29E">#{item.item_code || item.id}</span>
                    </div>
                    {#if item.description}
                      <p class="text-sm text-#57534E/70 mb-2">{item.description}</p>
                    {/if}
                    <div class="flex flex-wrap gap-1">
                      {#if item.is_gluten_free}<span class="text-xs bg-emerald-50 text-emerald-700 rd-md px-1.5 py-0.5">GF</span>{/if}
                      {#if item.is_sweet}<span class="text-xs bg-#FEE2E2 text-#EF4136 rd-md px-1.5 py-0.5">Sweet</span>{/if}
                      {#each item.allergen_codes || [] as code}<span class="text-xs bg-amber-50 text-amber-700 rd-full px-1.5 py-0.5 fw600">{code}</span>{/each}
                      {#each item.dietary_tags || [] as tag}<span class="text-xs bg-#FCEBDC text-#5C3D2E rd-md px-1.5 py-0.5">{tag}</span>{/each}
                    </div>
                  </div>
                  <div class="text-right flex-shrink-0 ml-4">
                    <span class="text-lg fw700 text-#EF4136 block">{item.price} Kč</span>
                    {#if item.price_tiers?.length}
                      {#each item.price_tiers as tier}
                        <span class="text-xs text-#A8A29E block">{tier.quantity}: {tier.price} Kč</span>
                      {/each}
                    {/if}
                  </div>
                </div>
              </div>
            </div>
            {/each}
          </div>
        </section>
        {/each}
      {/if}
    </main>
  </div>
</div>
