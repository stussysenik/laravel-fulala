<script>
  import Nav from '../Components/Nav.svelte'
  import Footer from '../Components/Footer.svelte'
  import { tab } from '../lib/variants'

  let { items = {} } = $props()
  let active = $state('')
  $effect(() => { if (!active) active = Object.keys(items)[0] || '' })
</script>

<Nav current="gallery" />

<main class="page-enter">
  <section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-#EF4136 text-sm fw600 uppercase tracking-widest text-center mb-3">Visual Feast</p>
      <h1 class="f-display text-3xl md:text-4xl leading-tight text-#EF4136 text-center mb-10">Gallery</h1>

      {#if Object.keys(items).length === 0}
        <p class="text-center text-#A8A29E text-lg py-16">Gallery coming soon.</p>
      {:else}
        <div class="flex justify-center gap-2 mb-8 flex-wrap">
          {#each Object.keys(items) as cat}
            <button class={tab({ state: active === cat ? 'active' : 'inactive' })}
                    onclick={() => active = cat}>{cat}</button>
          {/each}
        </div>

        {#each Object.entries(items).filter(([k]) => k === active) as [category, categoryItems]}
          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            {#each categoryItems as item}
            <a href={item.media?.url} target="_blank"
               class="block rd-lg overflow-hidden shadow-sm no-underline group relative">
              <img src={item.media?.url} alt={item.title || ''}
                   class="w-full h-56 object-cover block transition-transform duration-300 group-hover:scale-105"
                   loading="lazy" />
              {#if item.title}
              <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-end p-5 transition-all">
                <p class="text-white text-base fw600">{item.title}</p>
              </div>
              {/if}
            </a>
            {/each}
          </div>
        {/each}
      {/if}
    </div>
  </section>
</main>

<Footer />
