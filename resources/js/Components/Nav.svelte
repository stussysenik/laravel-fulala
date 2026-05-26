<script>
  import { btn } from '../lib/variants'

  let { current = '', auth = {} } = $props()

  const links = [
    { href: '/menu',        label: 'Menu',         slug: 'menu' },
    { href: '/story',       label: 'Story',        slug: 'story' },
    { href: '/gallery',     label: 'Gallery',      slug: 'gallery' },
    { href: '/reservations', label: 'Reservations', slug: 'reservations' },
    { href: '/contact',     label: 'Contact',      slug: 'contact' },
  ]

  let mobileOpen = $state(false)
</script>

<nav class="bg-white/95 backdrop-blur border-b border-#F5F0EB sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
    <a href="/" class="f-display text-2xl text-#EF4136 hover:text-#C62828 no-underline transition-colors tracking-tight">
      FULALA
    </a>

    <div class="hidden md:flex items-center gap-8 text-sm fw500">
      {#each links as l}
        <a href={l.href} class="no-underline text-#5C3D2E hover:text-#EF4136 transition-colors fw500 {current === l.slug ? 'text-#EF4136 fw600' : ''}">
          {l.label}
        </a>
      {/each}
      {#if auth?.user}
        <a href="/admin" class="no-underline text-#EF4136/70 hover:text-#EF4136 transition-colors fw500 text-xs uppercase tracking-wider">Admin</a>
      {:else}
        <a href="/admin/login" class="no-underline text-#A8A29E hover:text-#5C3D2E transition-colors fw400 text-xs">Sign In</a>
      {/if}
      <a href="/order" class={btn({ size: 'sm' })}>Order Now</a>
    </div>

    <button class="md:hidden bg-transparent border-none text-2xl text-#EF4136 cursor-pointer p-2"
            onclick={() => mobileOpen = !mobileOpen}>
      {mobileOpen ? '✕' : '☰'}
    </button>
  </div>

  {#if mobileOpen}
  <div class="md:hidden bg-white border-t border-#F5F0EB pb-4 px-4">
    {#each links as l}
      <a href={l.href}
         class="block px-4 py-3 no-underline text-#5C3D2E text-sm fw500 border-b border-#F5F0EB {current === l.slug ? 'text-#EF4136 fw600' : ''}"
         onclick={() => mobileOpen = false}>{l.label}</a>
    {/each}
    {#if auth?.user}
      <a href="/admin" class="block px-4 py-3 no-underline text-#EF4136 text-sm fw600 border-b border-#F5F0EB" onclick={() => mobileOpen = false}>Admin</a>
    {:else}
      <a href="/admin/login" class="block px-4 py-3 no-underline text-#A8A29E text-sm" onclick={() => mobileOpen = false}>Sign In</a>
    {/if}
    <a href="/order" class={btn({ class: 'mt-3 w-full text-center' })} onclick={() => mobileOpen = false}>Order Now</a>
  </div>
  {/if}
</nav>
