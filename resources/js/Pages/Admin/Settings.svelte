<script>
    import AdminLayout from './Layout.svelte'
    let { settings = {} } = $props()
</script>

<AdminLayout>
    <h1 class="font-display text-3xl text-fulala-red mb-8">Settings</h1>
    <form method="post" action="/admin/settings" class="max-w-lg space-y-4">
        <div>
            <label for="s-hero_title" class="block text-sm font-medium text-fulala-brown mb-1">Hero Title</label>
            <input id="s-hero_title" name="hero_title" value="{settings.hero_title || 'FULALA'}" class="w-full border border-fulala-orange rounded-lg px-4 py-3" />
        </div>
        <div>
            <label for="s-hero_subtitle" class="block text-sm font-medium text-fulala-brown mb-1">Hero Subtitle</label>
            <input id="s-hero_subtitle" name="hero_subtitle" value="{settings.hero_subtitle || ''}" class="w-full border border-fulala-orange rounded-lg px-4 py-3" />
        </div>
        <div>
            <label for="s-address" class="block text-sm font-medium text-fulala-brown mb-1">Address</label>
            <input id="s-address" name="address" value="{settings.address || ''}" class="w-full border border-fulala-orange rounded-lg px-4 py-3" />
        </div>
        <button type="submit" class="bg-fulala-red text-white px-6 py-3 rounded-lg font-semibold">Save Settings</button>
    </form>
</AdminLayout>
