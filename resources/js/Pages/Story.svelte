<script>
  import Nav from '../Components/Nav.svelte'
  import Footer from '../Components/Footer.svelte'

  let { content = { sections: [] }, auth = {} } = $props()
</script>

<Nav current="story" {auth} />

<main class="page-enter">
  <section class="py-16 md:py-20 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-#EF4136 text-sm fw600 uppercase tracking-widest text-center mb-3">The Journey</p>
      <h1 class="f-display text-3xl md:text-4xl leading-tight text-#EF4136 text-center mb-12">Our Story</h1>

      {#if content.sections.length === 0}
        <p class="text-center text-#A8A29E text-lg py-16">Our story is being written...</p>
      {:else}
        <div class="flex flex-col gap-16">
          {#each content.sections as section, i}
          <div class="flex flex-col md:flex-row gap-8 items-center {i % 2 ? 'md:flex-row-reverse' : ''}">
            <div class="flex-1">
              <h2 class="f-display text-2xl text-#5C3D2E mb-4">{section.title || ''}</h2>
              <p class="text-base leading-relaxed text-#57534E/80">{section.body || ''}</p>
            </div>
            {#if section.image}
            <div class="flex-1">
              <img src={section.image} alt={section.title || ''} class="w-full h-64 object-cover rd-lg shadow-sm" loading="lazy" />
            </div>
            {/if}
          </div>
          {/each}
        </div>
      {/if}
    </div>
  </section>
</main>

<Footer />
