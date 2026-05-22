<script>
    let { categories = [], cart = null, flash = {} } = $props()
    let tableCode = new URLSearchParams(window.location.search).get('code') || ''

    async function addToCart(itemId) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        await fetch('/cart/add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ menu_item_id: itemId, quantity: 1 }),
        })
        window.location.reload()
    }
</script>

<div class="min-h-screen bg-fulala-cream pb-20">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="font-display text-4xl text-fulala-red text-center mb-8">Order Food</h1>

        {#if flash.success}
        <div class="bg-green-500 text-white text-center py-3 rounded-lg mb-6">{flash.success}</div>
        {/if}

        {#each categories as category}
        <div class="mb-10">
            <h2 class="font-display text-2xl text-fulala-brown mb-4">{category.name}</h2>
            <div class="space-y-3">
                {#each category.menu_items as item}
                <div class="bg-white rounded-lg p-4 shadow-sm border border-fulala-orange flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold text-fulala-brown">{item.name}</h3>
                        {#if item.description}<p class="text-sm text-fulala-brown/60">{item.description}</p>{/if}
                        <span class="text-fulala-red font-bold mt-1 inline-block">{item.price} Kč</span>
                    </div>
                    <button class="px-4 py-2 bg-fulala-red text-white rounded-full text-sm font-medium hover:bg-fulala-red/90"
                            onclick={addToCart(item.id)}>
                        + Add
                    </button>
                </div>
                {/each}
            </div>
        </div>
        {/each}

        {#if cart}
        <div class="mt-12 bg-white rounded-lg p-6 shadow-lg border border-fulala-red">
            <h2 class="font-display text-2xl text-fulala-brown mb-4">Your Order</h2>
            {#if cart.items?.length}
            <div class="space-y-3 mb-4">
                {#each cart.items as orderItem}
                <div class="flex justify-between text-fulala-brown">
                    <span>{orderItem.quantity}x {orderItem.name}</span>
                    <span>{orderItem.unit_price * orderItem.quantity} Kč</span>
                </div>
                {/each}
            </div>
            <div class="border-t border-fulala-orange pt-4 flex justify-between font-bold text-lg">
                <span>Total</span>
                <span class="text-fulala-red">{cart.total} Kč</span>
            </div>
            {:else}
            <p class="text-fulala-brown/60">Your cart is empty.</p>
            {/if}
        </div>
        {/if}
    </div>
</div>
