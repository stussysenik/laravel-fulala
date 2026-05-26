<script>
  import { router } from '@inertiajs/core'

  let { items = [] } = $props()

  $effect(() => {
    const fn = () => router.reload({ only: ['items'], preserveState: true })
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
    .tv-wrapper { height: 100vh; width: 100vw; display: flex; flex-direction: column; overflow: hidden; }
    .tv-scroll { flex: 1; overflow-y: auto; overflow-x: hidden; }
    .tv-card { background: rgba(255,255,255,.1); border-radius: .75rem; padding: 1rem 1.25rem; display: flex; align-items: flex-start; gap: 1rem; }
    .tv-img { width: 120px; height: 120px; border-radius: .5rem; object-fit: cover; flex-shrink: 0; }

    @media (min-height: 1000px) {
      .tv-wrapper { padding: 1.5rem; }
      .tv-title { font-size: 4rem; }
      .tv-card { padding: 1.75rem; border-radius: 1rem; gap: 1.5rem; }
      .tv-img { width: 160px; height: 160px; }
      .tv-item-name { font-size: 2.25rem; }
      .tv-item-price { font-size: 2.5rem; }
      .tv-item-local { font-size: 1rem; }
      .tv-item-desc { font-size: 1rem; }
      .tv-tag { font-size: 0.875rem; padding: .25rem .75rem; }
      .tv-allergen { font-size: 0.875rem; }
    }

    @media (min-height: 1500px) {
      .tv-title { font-size: 5rem; }
      .tv-card { padding: 2.5rem; gap: 2rem; }
      .tv-img { width: 200px; height: 200px; }
      .tv-item-name { font-size: 2.75rem; }
      .tv-item-price { font-size: 3rem; }
    }
  </style>
</svelte:head>

<div class="tv-rotation-wrapper">
<div class="tv-wrapper bg-#EF4136 text-white p-2 sm:p-3">
  <h1 class="tv-title text-center f-display text-2xl sm:text-3xl md:text-4xl py-2 flex-shrink-0">
    🥟 Dumplings
  </h1>
  <div class="tv-scroll">
    <div class="flex flex-col gap-3 sm:gap-4 p-2" style="max-width: 900px; margin: 0 auto; width: 100%;">
      {#each items as item}
      <div class="tv-card">
        {#if item.image_url}
          <img src={item.image_url} alt={item.name} class="tv-img" loading="lazy" />
        {/if}
        <div class="flex-1 min-w-0">
          <div class="flex justify-between items-start gap-4 mb-1">
            <div class="flex-1 min-w-0">
              <h3 class="tv-item-name font-700 text-white text-lg sm:text-xl">{item.name}</h3>
              {#if item.name_local}<p class="tv-item-local text-white/50 text-xs sm:text-sm">{item.name_local}</p>{/if}
              {#if item.name_chinese}<p class="tv-item-local text-white/40 text-xs sm:text-sm">{item.name_chinese}</p>{/if}
            </div>
            <div class="text-right flex-shrink-0">
              <span class="tv-item-price font-700 text-lg sm:text-xl">{item.price} Kč</span>
              {#if item.quantity}<p class="text-white/30 text-xs">{item.quantity}</p>{/if}
            </div>
          </div>
          {#if item.description}<p class="tv-item-desc text-white/60 text-xs sm:text-sm mb-2">{item.description}</p>{/if}
          {#if item.price_tiers?.length}
            <div class="flex flex-wrap gap-2 mb-2">
              {#each item.price_tiers as tier}
                <span class="tv-tag text-xs text-white/80 bg-white/20 rounded-full px-2 py-1">{tier.quantity}: {tier.price} Kč</span>
              {/each}
            </div>
          {/if}
          <div class="flex flex-wrap gap-1.5 items-center">
            {#if item.is_gluten_free}<span class="tv-tag text-xs text-white/70 bg-white/20 rounded-full px-2 py-0.5">GF</span>{/if}
            {#if item.is_sweet}<span class="tv-tag text-xs text-white/70 bg-white/20 rounded-full px-2 py-0.5">Sweet</span>{/if}
            {#each item.allergen_codes || [] as code}<span class="tv-allergen text-xs text-white/70 bg-white/15 rounded-full px-2 py-0.5 fw600">{code}</span>{/each}
            {#each item.dietary_tags || [] as tag}<span class="tv-tag text-xs text-white/70 bg-white/20 rounded-full px-2 py-0.5">{tag}</span>{/each}
          </div>
        </div>
      </div>
      {/each}
    </div>
  </div>
</div>
</div>
