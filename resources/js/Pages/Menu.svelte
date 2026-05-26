<script>
  import Nav from '../Components/Nav.svelte'
  import Footer from '../Components/Footer.svelte'
  import { btn, card, tag } from '../lib/variants'

  let { categories = [], layout = 'standard-list', auth = {} } = $props()
</script>

<Nav current="menu" {auth} />

<main class="page-enter">
  <section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <p class="text-#EF4136 text-sm fw600 uppercase tracking-widest mb-3">Carefully Crafted</p>
        <h1 class="f-display text-3xl md:text-4xl leading-tight text-#EF4136 mb-4">Our Menu</h1>
        <p class="text-base leading-relaxed text-#57534E max-w-lg mx-auto mb-6">
          Fresh dumplings and noodles, made daily with premium ingredients
        </p>
        <div class="flex justify-center gap-4">
          <a href="/export/menu.pdf" class={btn({ variant: 'outline' })} target="_blank">Download PDF</a>
          <a href="/order" class={btn()}>Order Online</a>
        </div>
      </div>

      {#if categories.length === 0}
        <p class="text-center text-#A8A29E text-lg py-16">Menu coming soon. Check back shortly!</p>
      {:else}
        {#each categories as category}
        <div class="mb-12">
          <div class="flex items-center gap-3 mb-6">
            <h2 class="f-display text-2xl md:text-3xl text-#5C3D2E m-0">{category.name}</h2>
            {#if category.name_local}
              <span class="text-sm text-#EF4136 fw500">{category.name_local}</span>
            {/if}
            <div class="flex-1 border-t border-#F5F0EB ml-4"></div>
          </div>

          {#if layout === 'card-grid'}
            <div class="grid gap-5 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
              {#each category.menu_items as item}
              <div class={card({ shadow: 'md', class: 'flex flex-col' })}>
                <div class="flex justify-between items-start mb-3">
                  <div class="flex-1">
                    <h3 class="text-base fw600 text-#1C1917 mb-1">{item.name}</h3>
                    {#if item.name_local || item.name_chinese}
                      <p class="text-xs text-#A8A29E mb-1">
                        {item.name_local || ''}{item.name_local && item.name_chinese ? ' · ' : ''}{item.name_chinese || ''}
                      </p>
                    {/if}
                  </div>
                  <span class="text-lg fw700 text-#EF4136 ml-3 flex-shrink-0">{item.price} Kč</span>
                </div>
                {#if item.description}
                  <p class="text-sm text-#57534E/80 flex-1">{item.description}</p>
                {/if}
                <div class="flex flex-wrap gap-1.5 mt-4">
                  {#if item.is_gluten_free}<span class={tag({ variant: 'gf' })}>GF</span>{/if}
                  {#if item.is_sweet}<span class={tag({ variant: 'brand' })}>Sweet</span>{/if}
                  {#if item.item_code}<span class={tag({ variant: 'neutral', class: 'bg-#F5F0EB text-#A8A29E' })}>#{item.item_code}</span>{/if}
                  {#each item.dietary_tags || [] as dt}<span class={tag()}>{dt}</span>{/each}
                </div>
              </div>
              {/each}
            </div>
          {:else}
            <div class="border-t border-#F5F0EB">
              {#each category.menu_items as item}
              <div class="flex justify-between items-start py-4 border-t border-#F5F0EB first:border-t-0">
                <div class="flex-1">
                  <div class="flex items-center gap-2">
                    <h3 class="fw600 text-#1C1917 text-base m-0">{item.name}</h3>
                    {#if item.item_code}
                      <span class="text-xs text-#A8A29E">#{item.item_code}</span>
                    {/if}
                  </div>
                  {#if item.name_local || item.name_chinese}
                    <p class="text-xs text-#A8A29E mt-1">
                      {item.name_local || ''}{item.name_local && item.name_chinese ? ' · ' : ''}{item.name_chinese || ''}
                    </p>
                  {/if}
                  {#if item.description}
                    <p class="text-sm text-#57534E/80 mt-1 max-w-lg">{item.description}</p>
                  {/if}
                  {#if item.allergen_codes?.length}
                    <p class="text-xs text-#A8A29E/70 mt-1">Allergens: {item.allergen_codes.join(', ')}</p>
                  {/if}
                  <div class="flex flex-wrap gap-1.5 mt-2">
                    {#if item.is_gluten_free}<span class={tag({ variant: 'gf' })}>GF</span>{/if}
                    {#if item.is_sweet}<span class={tag({ variant: 'brand' })}>Sweet</span>{/if}
                    {#each item.dietary_tags || [] as dt}<span class={tag()}>{dt}</span>{/each}
                  </div>
                </div>
                <div class="flex-shrink-0 ml-6 text-right">
                  <span class="text-lg fw700 text-#EF4136 block">{item.price} Kč</span>
                  {#if item.price_tiers?.length}
                    {#each item.price_tiers as tier}
                      <span class="text-xs text-#A8A29E block">{tier.quantity}: {tier.price} Kč</span>
                    {/each}
                  {/if}
                </div>
              </div>
              {/each}
            </div>
          {/if}
        </div>
        {/each}
      {/if}
    </div>
  </section>
</main>

<Footer />
