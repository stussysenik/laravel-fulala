<script>
    import AdminLayout from './Layout.svelte'
    let { reservations = { data: [] } } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Reservations</h1>
    <div class="bg-white rounded-lg border border-fulala-orange overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-fulala-orange"><tr><th class="p-3 text-left">Guest</th><th class="p-3 text-left">Party</th><th class="p-3 text-left">Date</th><th class="p-3 text-left">Time</th><th class="p-3 text-left">Status</th></tr></thead>
            <tbody>
                {#each reservations.data as r}
                <tr class="border-t border-fulala-orange">
                    <td class="p-3">{r.guest_name}</td>
                    <td class="p-3">{r.party_size}</td>
                    <td class="p-3">{r.date}</td>
                    <td class="p-3">{r.time_slot}</td>
                    <td class="p-3"><span class="px-2 py-0.5 rounded-full text-xs {r.status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">{r.status}</span></td>
                </tr>
                {/each}
            </tbody>
        </table>
    </div>
</AdminLayout>
