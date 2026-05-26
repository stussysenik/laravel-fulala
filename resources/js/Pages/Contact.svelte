<script>
  import Nav from '../Components/Nav.svelte'
  import Footer from '../Components/Footer.svelte'
  import { btn } from '../lib/variants'

  let { flash = {}, auth = {} } = $props()
</script>

<Nav current="contact" {auth} />

<main class="page-enter">
  <section class="py-16 md:py-20 bg-#FFF8F0">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-#EF4136 text-sm fw600 uppercase tracking-widest text-center mb-3">Get In Touch</p>
      <h1 class="f-display text-3xl md:text-4xl leading-tight text-#EF4136 text-center mb-12">Contact</h1>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rd-lg border border-#F5F0EB p-6">
          <h2 class="f-display text-2xl text-#5C3D2E mb-6">Visit Us</h2>
          <div class="flex flex-col gap-5">
            <div class="flex gap-3 items-start">
              <span class="text-2xl">📍</span>
              <div>
                <p class="fw600 text-#1C1917 text-sm mb-1">Address</p>
                <p class="text-#57534E/80 text-sm">Kostečná 121/3<br>110 00 Prague 1<br>Old Town</p>
              </div>
            </div>
            <div class="flex gap-3 items-start">
              <span class="text-2xl">🕐</span>
              <div>
                <p class="fw600 text-#1C1917 text-sm mb-1">Hours</p>
                <p class="text-#57534E/80 text-sm">Mon–Sun<br>11:00–22:00</p>
              </div>
            </div>
            <div class="flex gap-3 items-start">
              <span class="text-2xl">📞</span>
              <div>
                <p class="fw600 text-#1C1917 text-sm mb-1">Phone</p>
                <a href="tel:+420123456789" class="text-#57534E/80 no-underline text-sm hover:text-#EF4136 transition">+420 123 456 789</a>
              </div>
            </div>
            <div class="flex gap-3 items-start">
              <span class="text-2xl">✉️</span>
              <div>
                <p class="fw600 text-#1C1917 text-sm mb-1">Email</p>
                <a href="mailto:ahoj@fulala.cz" class="text-#57534E/80 no-underline text-sm hover:text-#EF4136 transition">ahoj@fulala.cz</a>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-#3E2723 rd-lg p-6 flex flex-col items-center justify-center text-center text-white/80">
          <p class="text-4xl mb-4">📍</p>
          <p class="text-lg fw600 text-white mb-2">Kostečná 121/3, Prague 1</p>
          <p class="text-white/50 text-sm mb-4">Find us in the heart of Old Town</p>
          <a href="https://maps.google.com/?q=Kostečná+121/3,+Prague" target="_blank"
             class={btn({ variant: 'white', size: 'sm' })}>Open in Google Maps →</a>
        </div>
      </div>
    </div>
  </section>
</main>

<Footer />
