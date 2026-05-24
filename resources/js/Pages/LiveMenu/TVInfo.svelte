<script>
  let { featured = [] } = $props()

  $effect(() => {
    const fn = () => window.location.reload()
    document.addEventListener('fulala:menu-updated', fn)
    return () => document.removeEventListener('fulala:menu-updated', fn)
  })
</script>

<svelte:head>
  <style>
    .tv-wrapper { min-height: 100dvh; display: flex; flex-direction: column; align-items: center; justify-content: center; }
    .tv-card { background: white; border-radius: .75rem; padding: 1.25rem; border-left: 4px solid #EF4136; box-shadow: 0 2px 8px rgba(0,0,0,.06); }

    @media (min-height: 1000px) {
      .tv-wrapper { padding: 3rem; }
      .tv-title { font-size: 4.5rem; }
      .tv-subtitle { font-size: 1.5rem; }
      .tv-card { padding: 2rem; border-radius: 1.25rem; }
      .tv-item-name { font-size: 2.25rem; }
      .tv-item-price { font-size: 2.5rem; }
      .tv-item-local { font-size: 1.125rem; }
      .tv-item-desc { font-size: 1.125rem; }
      .tv-tag { font-size: 1rem; padding: .375rem 1rem; }
      .tv-allergen { font-size: .875rem; }
    }

    @media (min-height: 1500px) {
      .tv-title { font-size: 6rem; }
      .tv-card { padding: 2.75rem; }
      .tv-item-name { font-size: 3rem; }
      .tv-item-price { font-size: 3.25rem; }
    }

    @media (max-height: 499px) {
      .tv-title { font-size: 1.5rem; margin-bottom: .25rem; }
      .tv-card { padding: .5rem .75rem; border-radius: .5rem; }
      .tv-item-name { font-size: 1rem; }
      .tv-item-price { font-size: 1rem; }
      .tv-item-local { font-size: .625rem; }
      .tv-item-desc { font-size: .625rem; }
    }
  </style>
</svelte:head>

<div class="tv-wrapper min-h-dvh bg-#FFF8F0 p-3 sm:p-4 md:p-6">
  <h1 class="tv-title f-display text-4xl sm:text-5xl md:text-6xl text-#EF4136 mb-1 sm:mb-2 text-center">Today's Specials</h1>
  <p class="tv-subtitle text-sm sm:text-base text-#A8A29E mb-4 sm:mb-6 md:mb-8 text-center">⭐ Featured items fresh from the kitchen</p>

  {#if featured.length === 0}
    <p class="text-#A8A29E text-lg sm:text-2xl text-center mt-8">No specials today. Check back soon!</p>
  {:else}
    <div class="w-full max-w-5xl px-2 sm:px-4">
      {#each featured as item}
      <div class="tv-card mb-3 sm:mb-4 md:mb-5">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2">
          <div class="flex-1">
            <h3 class="tv-item-name font-700 text-#5C3D2E text-xl sm:text-2xl md:text-3xl mb-1 sm:mb-2">{item.name}</h3>
            {#if item.name_local}<p class="tv-item-local text-#EF4136 text-sm sm:text-base mb-1 sm:mb-2">{item.name_local}</p>{/if}
            {#if item.name_chinese}<p class="tv-item-local text-#A8A29E text-xs sm:text-sm mb-1 sm:mb-2">{item.name_chinese}</p>{/if}
            {#if item.description}<p class="tv-item-desc text-#57534E/70 text-xs sm:text-sm md:text-base mb-2 sm:mb-3">{item.description}</p>{/if}
            <div class="flex flex-wrap gap-1.5 sm:gap-2">
              {#if item.is_gluten_free}<span class="tv-tag text-xs bg-emerald-50 text-emerald-700 rounded-full px-2 py-1">GF</span>{/if}
              {#if item.is_sweet}<span class="tv-tag text-xs bg-#FEE2E2 text-#EF4136 rounded-full px-2 py-1">Sweet</span>{/if}
              {#if item.is_featured}<span class="tv-tag text-xs bg-amber-50 text-amber-700 rounded-full px-2 py-1">Featured</span>{/if}
              {#each item.dietary_tags || [] as tag}<span class="tv-tag text-xs bg-#FCEBDC text-#5C3D2E rounded-full px-2 py-1">{tag}</span>{/each}
            </div>
          </div>
          <span class="tv-item-price font-700 text-2xl sm:text-3xl md:text-4xl text-#EF4136 flex-shrink-0 text-right sm:text-left">{item.price} Kč</span>
        </div>
        {#if item.price_tiers?.length}
          <div class="flex gap-2 mt-2">
            {#each item.price_tiers as tier}
              <span class="tv-tag text-xs bg-#FCEBDC text-#5C3D2E rounded-full px-2.5 py-1">{tier.quantity}: {tier.price} Kč</span>
            {/each}
          </div>
        {/if}
        {#if item.allergen_codes?.length}
          <p class="tv-allergen text-xs text-#A8A29E mt-2">Allergens: {item.allergen_codes.join(', ')}</p>
        {/if}
      </div>
      {/each}
    </div>
  {/if}
</div>
