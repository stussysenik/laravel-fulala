<script>
  import Nav from '../Components/Nav.svelte'
  import Footer from '../Components/Footer.svelte'
  import { btn, card, input } from '../lib/variants'
  import { reservationMachine } from '../machines/index'
  import { useActor } from '@xstate/svelte'
  import { debounce } from '../effects'

  let { flash = {} } = $props()

  let guest_name = $state('')
  let phone = $state('')
  let email = $state('')
  let party_size = $state('2')
  let date = $state('')
  let time_slot = $state('')
  let notes = $state('')
  let submitted = $state(false)
  let error = $state('')

  const slots = ['11:00','11:30','12:00','12:30','13:00','13:30','17:00','17:30','18:00','18:30','19:00','19:30','20:00','20:30']

  const debouncedValidate = debounce(() => {
    if (party_size && parseInt(party_size) > 8) {
      error = 'For parties over 8, please call us directly.'
    } else {
      error = ''
    }
  }, 500)

  $effect(() => { if (guest_name && phone && date && time_slot) error = '' })

  async function handleSubmit(e) {
    e.preventDefault()
    error = ''
    const token = document.querySelector('meta[name="csrf-token"]')?.content || ''
    const res = await fetch('/reservations', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
      body: JSON.stringify({ guest_name, phone, email, party_size, date, time_slot, notes }),
    })
    if (res.ok) { submitted = true }
    else { const d = await res.json(); error = d.message || 'Failed to submit reservation' }
  }
</script>

<Nav current="reservations" />

<main class="page-enter">
  <section class="py-16 md:py-20 bg-#FFF8F0">
    <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-#EF4136 text-sm fw600 uppercase tracking-widest text-center mb-3">Book Now</p>
      <h1 class="f-display text-3xl md:text-4xl leading-tight text-#EF4136 text-center mb-3">Reservations</h1>
      <p class="text-center text-#57534E/80 text-sm mb-8">Book a table at FULALA. For parties over 8, please call us.</p>

      {#if error}
        <div class="bg-red-50 text-red-800 px-4 py-3 rd-lg mb-6 text-sm border border-red-200">{error}</div>
      {/if}

      {#if submitted}
        <div class={card({ shadow: 'md', class: 'text-center py-8' })}>
          <p class="f-display text-4xl text-#EF4136 mb-4">✓</p>
          <h2 class="text-2xl fw600 text-#1C1917 mb-3">Reservation Request Sent!</h2>
          <p class="text-sm text-#57534E/80 mb-6">We'll confirm your reservation shortly.</p>
          <a href="/" class={btn()}>Back to Home</a>
        </div>
      {:else}
        <div class={card({ shadow: 'sm' })}>
          <form method="post" action="/reservations" onsubmit={handleSubmit} class="flex flex-col gap-4">
            <div>
              <label class="block text-xs fw600 text-#5C3D2E mb-1" for="r-name">Name *</label>
              <input id="r-name" class={input()} type="text" bind:value={guest_name} required />
            </div>
            <div>
              <label class="block text-xs fw600 text-#5C3D2E mb-1" for="r-phone">Phone *</label>
              <input id="r-phone" class={input()} type="tel" bind:value={phone} required />
            </div>
            <div>
              <label class="block text-xs fw600 text-#5C3D2E mb-1" for="r-email">Email</label>
              <input id="r-email" class={input()} type="email" bind:value={email} />
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs fw600 text-#5C3D2E mb-1" for="r-date">Date *</label>
                <input id="r-date" class={input()} type="date" bind:value={date} required min={new Date().toISOString().slice(0,10)} />
              </div>
              <div>
                <label class="block text-xs fw600 text-#5C3D2E mb-1" for="r-time">Time *</label>
                <select id="r-time" class={input()} bind:value={time_slot} required>
                  <option value="">Select</option>
                  {#each slots as s}<option value={s}>{s}</option>{/each}
                </select>
              </div>
            </div>
            <div>
              <label class="block text-xs fw600 text-#5C3D2E mb-1" for="r-size">Party Size *</label>
              <input id="r-size" class={input()} type="number" min="1" max="50" bind:value={party_size} oninput={debouncedValidate} required />
            </div>
            <div>
              <label class="block text-xs fw600 text-#5C3D2E mb-1" for="r-notes">Special Requests</label>
              <textarea id="r-notes" class={input()} rows="3" bind:value={notes}></textarea>
            </div>
            <button type="submit" class={btn({ class: 'w-full mt-2' })}>Request Reservation</button>
          </form>
        </div>
      {/if}
    </div>
  </section>
</main>

<Footer />

{#if flash.success}
  <div class="fixed top-5 right-5 z-100 p-4 rd-lg shadow-lg bg-emerald-500 text-white text-sm animate fadeIn">{flash.success}</div>
{/if}
