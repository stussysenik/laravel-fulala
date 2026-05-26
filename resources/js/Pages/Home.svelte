<script>
  import Nav from '../Components/Nav.svelte'
  import Footer from '../Components/Footer.svelte'
  import Toast from '../Components/Toast.svelte'
  import WaitingTime from '../Components/WaitingTime.svelte'
  import { btn, card } from '../lib/variants'

  let { featured = [], settings = {}, flash = {}, auth = {} } = $props()
</script>

<Nav current="home" {auth} />

<main class="page-enter">
  <!-- Hero -->
  <section class="relative bg-white border-b border-#F5F0EB">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-32">
      <div class="max-w-2xl mx-auto text-center">
        <p class="text-#EF4136 text-sm fw600 uppercase tracking-widest mb-4">
          {settings.hero_subtitle || 'Old School New Soul'}
        </p>
        <h1 class="f-display text-5xl md:text-7xl lg:text-8xl leading-none text-#EF4136 mb-6">
          {settings.hero_title || 'FULALA'}
        </h1>
        <p class="text-lg leading-relaxed text-#57534E max-w-lg mx-auto mb-8">
          Fresh hand-pulled noodles & dumplings in the heart of Prague's Old Town. Crafted with tradition, served with soul.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="/menu" class={btn({ size: 'lg' })}>View Menu</a>
          <a href="/reservations" class={btn({ variant: 'outline', size: 'lg' })}>Reserve a Table</a>
          <a href="/order" class={btn({ variant: 'ghost', size: 'lg' })}>Order via QR</a>
        </div>
        <div class="mt-8 max-w-xs mx-auto">
          <WaitingTime />
        </div>
      </div>
    </div>
  </section>

  <!-- Feature cards -->
  <section class="py-16 md:py-20 bg-#FFF8F0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="f-display text-3xl md:text-4xl leading-tight text-#EF4136">The FULALA Experience</h2>
      </div>
      <div class="grid gap-4 grid-cols-2 lg:grid-cols-4">
        <div class={card({ shadow: 'md' })}>
          <div class="text-center">
            <div class="text-4xl mb-4">🥟</div>
            <h3 class="text-lg fw600 text-#5C3D2E mb-2">Handmade Dumplings</h3>
            <p class="text-sm text-#57534E/80">Fresh daily, folded by hand — each one a small parcel of tradition</p>
          </div>
        </div>
        <div class={card({ shadow: 'md' })}>
          <div class="text-center">
            <div class="text-4xl mb-4">🍜</div>
            <h3 class="text-lg fw600 text-#5C3D2E mb-2">Pulled Noodles</h3>
            <p class="text-sm text-#57534E/80">Stretched to order, never pre-cooked — the soul of our kitchen</p>
          </div>
        </div>
        <div class={card({ shadow: 'md' })}>
          <div class="text-center">
            <div class="text-4xl mb-4">📍</div>
            <h3 class="text-lg fw600 text-#5C3D2E mb-2">Old Town Prague</h3>
            <p class="text-sm text-#57534E/80">Kostečná 121/3, steps from Charles Bridge in historic Staré Město</p>
          </div>
        </div>
        <div class={card({ shadow: 'md' })}>
          <div class="text-center">
            <div class="text-4xl mb-4">📱</div>
            <h3 class="text-lg fw600 text-#5C3D2E mb-2">QR Ordering</h3>
            <p class="text-sm text-#57534E/80">Scan at your table, order from your phone — food comes to you</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery preview -->
  {#if featured.length > 0}
  <section id="featured" class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="f-display text-3xl md:text-4xl leading-tight text-#EF4136 text-center mb-12">Gallery</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        {#each featured.slice(0, 8) as item}
          <div class="rd-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
            <img src={item.media?.url} alt={item.title} class="w-full h-48 object-cover block" loading="lazy" />
          </div>
        {/each}
      </div>
      <div class="text-center mt-8">
        <a href="/gallery" class={btn({ variant: 'outline' })}>View Full Gallery</a>
      </div>
    </div>
  </section>
  {/if}

  <!-- CTA -->
  <section class="py-16 md:py-20 bg-#EF4136">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="f-display text-3xl md:text-4xl text-white mb-4">Ready to experience FULALA?</h2>
      <p class="text-white/70 text-lg mb-8 max-w-md mx-auto">Reserve your table or order directly from our menu — we'll take care of the rest.</p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="/reservations" class={btn({ variant: 'white', size: 'lg' })}>Make Reservation</a>
        <a href="/menu" class={btn({ variant: 'outline', size: 'lg', class: 'border-white/40 text-white hover:bg-white/10 hover:border-white' })}>Browse Menu</a>
      </div>
    </div>
  </section>
</main>

<Footer {settings} />

{#if flash.success}
  <Toast message={flash.success} type="success" />
{/if}
