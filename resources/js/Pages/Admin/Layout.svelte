<script>
  let { children, flash = {} } = $props()
  let sidebarOpen = $state(false)

  const navItems = [
    { href: '/admin',           label: 'Dashboard',    icon: '📊' },
    { href: '/admin/menu',      label: 'Menu Items',   icon: '📋' },
    { href: '/admin/orders',    label: 'Orders / KDS', icon: '🔔' },
    { href: '/admin/reservations', label: 'Reservations', icon: '📅' },
    { href: '/admin/tables',    label: 'Tables',       icon: '🪑' },
    { href: '/admin/floor-plans', label: 'Floor Plans', icon: '🗺️' },
    { href: '/admin/qr-codes',  label: 'QR Codes',     icon: '📱' },
    { href: '/admin/gallery',   label: 'Gallery',      icon: '🖼️' },
    { href: '/admin/users',     label: 'Users & Staff', icon: '👥' },
    { href: '/admin/settings',  label: 'Settings',     icon: '⚙️' },
  ]

  const path = $derived(typeof window !== 'undefined' ? window.location.pathname : '')

  function closeSidebar() { sidebarOpen = false }
</script>

<div class="admin-layout">
  <!-- Mobile overlay -->
  {#if sidebarOpen}
    <div class="fixed inset-0 bg-black/30 z-40 lg:hidden" onclick={closeSidebar} role="presentation"></div>
  {/if}

  <!-- Sidebar -->
  <aside class="sidebar fixed lg:sticky top-0 left-0 z-50 w-64 h-dvh flex flex-col bg-white border-r border-#F5F0EB transform transition-transform duration-250 lg:translate-x-0 {sidebarOpen ? 'translate-x-0' : '-translate-x-full'}">
    <div class="px-5 py-5 border-b border-#F5F0EB flex items-center justify-between">
      <div>
        <a href="/admin" class="f-display text-2xl text-#EF4136 no-underline block hover:text-#C62828 transition">FULALA</a>
        <p class="text-xs text-#A8A29E mt-1">Admin Panel</p>
      </div>
      <button class="lg:hidden border-none bg-transparent text-#A8A29E text-xl cursor-pointer p-1" onclick={closeSidebar} aria-label="Close menu">✕</button>
    </div>
    <nav class="flex-1 px-3 py-4 flex flex-col gap-1 overflow-y-auto">
      {#each navItems as item}
        <a
          href={item.href}
          onclick={closeSidebar}
          class={path === item.href ? 'sidebar-link-active' : 'sidebar-link'}
        >
          <span class="mr-3">{item.icon}</span>{item.label}
        </a>
      {/each}
    </nav>
    <div class="px-4 py-4 border-t border-#F5F0EB">
      <div class="flex flex-col gap-2">
        <a href="/" target="_blank" class="text-xs text-#A8A29E no-underline hover:text-#EF4136 transition">← View Site</a>
        <form method="post" action="/admin/logout" class="m-0">
          <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
          <button class="border-none bg-transparent text-xs text-#A8A29E cursor-pointer hover:text-#EF4136 transition p-0">Logout</button>
        </form>
      </div>
    </div>
  </aside>

  <!-- Mobile top bar -->
  <div class="lg:hidden fixed top-0 left-0 right-0 z-30 bg-white border-b border-#F5F0EB h-12 flex items-center px-4 gap-3">
    <button class="border-none bg-transparent text-#5C3D2E text-xl cursor-pointer p-1" onclick={() => sidebarOpen = true} aria-label="Open menu">☰</button>
    <span class="f-display text-lg text-#EF4136">FULALA</span>
  </div>

  <!-- Main content -->
  <main class="flex-1 p-4 pt-16 md:p-6 md:pt-6 lg:p-8 lg:pt-8 overflow-auto w-full min-h-dvh">
    {#if flash?.success}
      <div class="bg-emerald-50 text-emerald-800 px-4 py-3 rd-lg mb-6 text-sm border border-emerald-200 animate fadeIn">{flash.success}</div>
    {/if}
    {#if flash?.error}
      <div class="bg-red-50 text-red-800 px-4 py-3 rd-lg mb-6 text-sm border border-red-200 animate fadeIn">{flash.error}</div>
    {/if}
    {@render children?.()}
  </main>
</div>
