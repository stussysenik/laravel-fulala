<script>
  let { items = [] } = $props()

  $effect(() => {
    const fn = () => window.location.reload()
    document.addEventListener('fulala:menu-updated', fn)
    return () => document.removeEventListener('fulala:menu-updated', fn)
  })
</script>

<svelte:head>
  <style>
    /* TV portrait ready (1080x1920) — use vh/vw scaling */
    .tv-wrapper { min-height: 100dvh; display: flex; flex-direction: column; }
    .tv-card { background: rgba(255,255,255,.1); border-radius: .75rem; padding: 1.5rem; display: flex; flex-direction: column; }

    @media (min-height: 1000px) {
      .tv-wrapper { padding: 2rem; }
      .tv-title { font-size: 4rem; }
      .tv-card { padding: 2.5rem; border-radius: 1.25rem; }
      .tv-item-name { font-size: 2.5rem; }
      .tv-item-price { font-size: 2.75rem; }
      .tv-item-local { font-size: 1.25rem; }
      .tv-item-desc { font-size: 1.125rem; }
      .tv-tag { font-size: 1rem; padding: .375rem 1rem; }
    }

    @media (min-height: 1500px) {
      .tv-title { font-size: 5rem; }
      .tv-card { padding: 3rem; }
      .tv-item-name { font-size: 3rem; }
      .tv-item-price { font-size: 3.5rem; }
    }

    @media (max-height: 499px) {
      .tv-title { font-size: 1.5rem; margin-bottom: .5rem; }
      .tv-card { padding: .5rem .75rem; border-radius: .5rem; }
      .tv-item-name { font-size: 1rem; }
      .tv-item-price { font-size: 1rem; }
      .tv-item-local { font-size: .625rem; }
      .tv-item-desc { font-size: .625rem; }
    }
  </style>
</svelte:head>

<div class="tv-wrapper min-h-dvh bg-#EF4136 text-white p-3 sm:p-4 md:p-6">
  <div class="max-w-6xl mx-auto w-full flex-1 flex flex-col">
    <h1 class="tv-title text-center f-display text-3xl sm:text-4xl md:text-5xl lg:text-6xl mb-4 sm:mb-6 md:mb-8">
      🥟 Dumplings
    </h1>
    <div class="flex-1 grid gap-3 sm:gap-4" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
      {#each items as item}
      <div class="tv-card">
        <div class="flex justify-between items-start mb-2">
          <div>
            <h3 class="tv-item-name font-700 text-white text-xl sm:text-2xl mb-1">{item.name}</h3>
            {#if item.name_local}<p class="tv-item-local text-white/50 text-xs sm:text-sm mb-1">{item.name_local}</p>{/if}
            {#if item.name_chinese}<p class="tv-item-local text-white/40 text-xs sm:text-sm mb-1">{item.name_chinese}</p>{/if}
          </div>
          <span class="tv-item-price font-700 text-xl sm:text-2xl ml-4 flex-shrink-0">{item.price} Kč</span>
        </div>
        {#if item.description}<p class="tv-item-desc text-white/60 text-xs sm:text-sm mb-3">{item.description}</p>{/if}
        {#if item.price_tiers?.length}
          <div class="flex flex-wrap gap-2 mb-3">
            {#each item.price_tiers as tier}
              <span class="tv-tag text-xs text-white/80 bg-white/20 rounded-full px-2.5 py-1">{tier.quantity}: {tier.price} Kč</span>
            {/each}
          </div>
        {/if}
        <div class="flex flex-wrap gap-2 mt-auto">
          {#if item.is_gluten_free}<span class="tv-tag text-xs text-white/70 bg-white/20 rounded-full px-2 py-1">GF</span>{/if}
          {#if item.is_sweet}<span class="tv-tag text-xs text-white/70 bg-white/20 rounded-full px-2 py-1">Sweet</span>{/if}
          {#each item.dietary_tags || [] as tag}<span class="tv-tag text-xs text-white/70 bg-white/20 rounded-full px-2 py-1">{tag}</span>{/each}
        </div>
      </div>
      {/each}
    </div>
  </div>
</div>
