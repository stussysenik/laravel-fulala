<script>
    let { flash = {} } = $props()
</script>

<nav class="bg-white/90 backdrop-blur border-b border-fulala-orange sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="/" class="font-display text-2xl text-fulala-red">FULALA</a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="/menu" class="hover:text-fulala-red transition">Menu</a>
            <a href="/story" class="hover:text-fulala-red transition">Story</a>
            <a href="/gallery" class="hover:text-fulala-red transition">Gallery</a>
            <a href="/reservations" class="hover:text-fulala-red transition text-fulala-red">Reservations</a>
            <a href="/contact" class="hover:text-fulala-red transition">Contact</a>
        </div>
    </div>
</nav>

<main>
    <section class="max-w-2xl mx-auto px-4 py-16">
        <h1 class="font-display text-5xl text-fulala-red text-center mb-12">Reservations</h1>

        <form method="post" action="/reservations" class="space-y-6">
            <div>
                <label for="field-name" class="block text-sm font-medium text-fulala-brown mb-1">Name</label>
                <input id="field-name" name="guest_name" required class="w-full border border-fulala-orange rounded-lg px-4 py-3 focus:outline-none focus:border-fulala-red" />
            </div>
            <div>
                <label for="field-phone" class="block text-sm font-medium text-fulala-brown mb-1">Phone</label>
                <input id="field-phone" name="phone" required type="tel" class="w-full border border-fulala-orange rounded-lg px-4 py-3 focus:outline-none focus:border-fulala-red" />
            </div>
            <div>
                <label for="field-email" class="block text-sm font-medium text-fulala-brown mb-1">Email</label>
                <input id="field-email" name="email" type="email" class="w-full border border-fulala-orange rounded-lg px-4 py-3 focus:outline-none focus:border-fulala-red" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="field-date" class="block text-sm font-medium text-fulala-brown mb-1">Date</label>
                    <input id="field-date" name="date" required type="date" class="w-full border border-fulala-orange rounded-lg px-4 py-3 focus:outline-none focus:border-fulala-red" />
                </div>
                <div>
                    <label for="field-time" class="block text-sm font-medium text-fulala-brown mb-1">Time</label>
                    <select id="field-time" name="time_slot" required class="w-full border border-fulala-orange rounded-lg px-4 py-3 focus:outline-none focus:border-fulala-red">
                        <option value="">Select time</option>
                        <option value="11:00">11:00</option>
                        <option value="11:30">11:30</option>
                        <option value="12:00">12:00</option>
                        <option value="12:30">12:30</option>
                        <option value="13:00">13:00</option>
                        <option value="17:00">17:00</option>
                        <option value="17:30">17:30</option>
                        <option value="18:00">18:00</option>
                        <option value="18:30">18:30</option>
                        <option value="19:00">19:00</option>
                        <option value="19:30">19:30</option>
                        <option value="20:00">20:00</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="field-size" class="block text-sm font-medium text-fulala-brown mb-1">Party Size</label>
                <input id="field-size" name="party_size" required type="number" min="1" max="50" value="2" class="w-full border border-fulala-orange rounded-lg px-4 py-3 focus:outline-none focus:border-fulala-red" />
            </div>
            <div>
                <label for="field-notes" class="block text-sm font-medium text-fulala-brown mb-1">Notes</label>
                <textarea id="field-notes" name="notes" rows="3" class="w-full border border-fulala-orange rounded-lg px-4 py-3 focus:outline-none focus:border-fulala-red"></textarea>
            </div>
            <button type="submit" class="w-full bg-fulala-red text-white py-4 rounded-lg font-semibold hover:bg-fulala-red/90 transition">Request Reservation</button>
        </form>
    </section>
</main>

<footer class="bg-fulala-brown text-white/80 py-8 text-sm">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <p>Kostečná 121/3, Prague 1 · Mon–Sun 11:00–22:00</p>
        <p class="mt-1">ahoj@fulala.cz</p>
    </div>
</footer>
