<script>
  let { settings = {} } = $props()
</script>

<footer class="bg-#3E2723 text-white/80 pt-12 pb-8 text-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
      <div>
        <p class="f-display text-2xl text-white/90 mb-3">FULALA</p>
        <p class="text-sm text-white/60 leading-relaxed">
          Fresh hand-pulled noodles & dumplings in the heart of Prague's Old Town. Crafted with tradition, served with soul.
        </p>
      </div>
      <div>
        <h4 class="text-sm fw600 text-white/70 mb-3 uppercase tracking-wider">Location</h4>
        <p class="text-sm text-white/60 leading-relaxed">{settings.address || 'Kostečná 121/3, 110 00 Prague 1'}</p>
      </div>
      <div>
        <h4 class="text-sm fw600 text-white/70 mb-3 uppercase tracking-wider">Hours</h4>
        <p class="text-sm text-white/60">{settings.hours || 'Mon–Sun 11:00–22:00'}</p>
        <p class="mt-2 text-sm text-white/60">
          <a href="tel:{settings.phone || '+420 123 456 789'}" class="text-white/60 no-underline hover:text-white transition-colors">{settings.phone || '+420 123 456 789'}</a>
        </p>
        <p class="text-sm text-white/60">
          <a href="mailto:{settings.email || 'ahoj@fulala.cz'}" class="text-white/60 no-underline hover:text-white transition-colors">{settings.email || 'ahoj@fulala.cz'}</a>
        </p>
      </div>
      <div>
        <h4 class="text-sm fw600 text-white/70 mb-3 uppercase tracking-wider">Links</h4>
        <div class="flex flex-col gap-2">
          <a href="/menu" class="text-white/50 text-sm no-underline hover:text-white transition-colors">Menu</a>
          <a href="/order" class="text-white/50 text-sm no-underline hover:text-white transition-colors">QR Order</a>
          <a href="/reservations" class="text-white/50 text-sm no-underline hover:text-white transition-colors">Reservations</a>
          <a href="/export/menu.pdf" class="text-white/50 text-sm no-underline hover:text-white transition-colors">PDF Menu</a>
          <a href="/admin" class="text-white/50 text-sm no-underline hover:text-white transition-colors">Admin</a>
        </div>
      </div>
    </div>
    <div class="border-t border-white/10 pt-6 text-center text-white/30 text-xs">
      &copy; {new Date().getFullYear()} FULALA — Old School New Soul. All rights reserved.
    </div>
  </div>
</footer>
