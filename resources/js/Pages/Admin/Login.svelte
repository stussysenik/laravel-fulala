<script>
    import AdminLayout from './Layout.svelte'
    let { flash = {} } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Login</h1>
    <form method="post" action="/admin/login" class="max-w-sm">
        <div class="mb-4">
            <label for="admin-email" class="block text-sm font-medium text-fulala-brown mb-1">Email</label>
            <input id="admin-email" name="email" type="email" required class="w-full border border-fulala-orange rounded-lg px-4 py-3" />
        </div>
        <div class="mb-6">
            <label for="admin-password" class="block text-sm font-medium text-fulala-brown mb-1">Password</label>
            <input id="admin-password" name="password" type="password" required class="w-full border border-fulala-orange rounded-lg px-4 py-3" />
        </div>
        <button type="submit" class="w-full bg-fulala-red text-white py-3 rounded-lg font-semibold">Login</button>
    </form>
</AdminLayout>
