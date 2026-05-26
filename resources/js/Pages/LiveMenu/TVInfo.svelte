<script>
  import { router } from '@inertiajs/core'

  let { featured = [] } = $props()

  $effect(() => {
    const fn = () => router.reload({ only: ['featured'], preserveState: true })
    document.addEventListener('fulala:menu-updated', fn)
    return () => document.removeEventListener('fulala:menu-updated', fn)
  })
</script>

<svelte:head>
  <style>
    .tv-rotation-wrapper {
      width: 100vh; height: 100vw;
      position: fixed; top: 50%; left: 50%;
      transform: translate(-50%, -50%) rotate(90deg);
      overflow: hidden;
    }
    .tv-wrapper { height: 100vh; width: 100vw; display: flex; flex-direction: column; align-items: center; justify-content: center; overflow: hidden; }
    .tv-scroll { flex: 1; overflow-y: auto; overflow-x: hidden; width: 100%; padding: 2rem; }
    .tv-card { background: white; border-radius: .75rem; padding: 1rem 1.25rem; border-left: 4px solid #EF4136; box-shadow: 0 2px 8px rgba(0,0,0,.06); display: flex; align-items: flex-start; gap: 1rem; margin-bottom: .75rem; }
    .tv-img { width: 100px; height: 100px; border-radius: .5rem; object-fit: cover; flex-shrink: 0; }

    @media (min-height: 1000px) {
      .tv-wrapper { padding: 2rem; }
      .tv-title { font-size: 4rem; }
      .tv-subtitle { font-size: 1.25rem; }
      .tv-card { padding: 1.5rem; border-radius: 1rem; gap: 1.5rem; margin-bottom: 1rem; }
      .tv-img { width: 140px; height: 140px; }
      .tv-item-name { font-size: 2rem; }
      .tv-item-price { font-size: 2.25rem; }
      .tv-item-local { font-size: 1rem; }
      .tv-item-desc { font-size: 1rem; }
      .tv-tag { font-size: 0.875rem; padding: .25rem .75rem; }
      .tv-allergen { font-size: 0.875rem; }
    }

    @media (min-height: 1500px) {
      .tv-title { font-size: 5rem; }
      .tv-card { padding: 2.25rem; gap: 2rem; }
      .tv-img { width: 180px; height: 180px; }
      .tv-item-name { font-size: 2.5rem; }
      .tv-item-price { font-size: 2.75rem; }
    }
  </style>
</svelte:head>

<div class="tv-rotation-wrapper">
<div class="tv-wrapper bg-#FFF8F0 p-3 sm:p-4">
  <h1 class="tv-title f-display text-3xl sm:text-4xl text-#EF4136 mb-1 text-center flex-shrink-0">Today's Specials</h1>
  <p class="tv-subtitle text-xs sm:text-sm text-#A8A29E mb-3 sm:mb-4 text-center flex-shrink-0">⭐ Featured items fresh from the kitchen</p>

  <div class="tv-scroll">
    {#if featured.length === 0}
      <p class="text-#A8A29E text-lg sm:text-2xl text-center mt-8">No specials today. Check back soon!</p>
    {:else}
      <div class="w-full max-w-4xl mx-auto">
        {#each featured as item}
        <div class="tv-card">
          {#if item.image_url}
            <img src={item.image_url} alt={item.name} class="tv-img" loading="lazy" />
          {/if}
          <div class="flex-1 min-w-0">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2">
              <div class="flex-1">
                <h3 class="tv-item-name font-700 text-#5C3D2E text-lg sm:text-xl">{item.name}</h3>
                {#if item.name_local}<p class="tv-item-local text-#EF4136 text-xs sm:text-sm">{item.name_local}</p>{/if}
                {#if item.name_chinese}<p class="tv-item-local text-#A8A29E text-xs">{item.name_chinese}</p>{/if}
                {#if item.description}<p class="tv-item-desc text-#57534E/70 text-xs sm:text-sm mb-1">{item.description}</p>{/if}
              </div>
              <span class="tv-item-price font-700 text-xl sm:text-2xl text-#EF4136 flex-shrink-0">{item.price} Kč</span>
            </div>
            {#if item.price_tiers?.length}
              <div class="flex gap-2 mt-1">
                {#each item.price_tiers as tier}
                  <span class="tv-tag text-xs bg-#FCEBDC text-#5C3D2E rounded-full px-2 py-0.5">{tier.quantity}: {tier.price} Kč</span>
                {/each}
              </div>
            {/if}
            <div class="flex flex-wrap gap-1.5 mt-1.5">
              {#if item.is_gluten_free}<span class="tv-tag text-xs bg-emerald-50 text-emerald-700 rounded-full px-2 py-0.5">GF</span>{/if}
              {#if item.is_sweet}<span class="tv-tag text-xs bg-#FEE2E2 text-#EF4136 rounded-full px-2 py-0.5">Sweet</span>{/if}
              {#if item.is_featured}<span class="tv-tag text-xs bg-amber-50 text-amber-700 rounded-full px-2 py-0.5">Featured</span>{/if}
              {#each item.allergen_codes || [] as code}<span class="tv-allergen text-xs bg-amber-50 text-amber-700 rounded-full px-2 py-0.5 fw600">{code}</span>{/each}
              {#each item.dietary_tags || [] as tag}<span class="tv-tag text-xs bg-#FCEBDC text-#5C3D2E rounded-full px-2 py-0.5">{tag}</span>{/each}
            </div>
          </div>
        </div>
        {/each}
      </div>
    {/if}
  </div>
</div>
</div>
