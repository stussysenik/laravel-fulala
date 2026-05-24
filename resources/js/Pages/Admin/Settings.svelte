<script>
  import AdminLayout from './Layout.svelte'
  import { btn, input } from '../../lib/variants'

  let { settings = {} } = $props()
  let storyJson = $state(JSON.stringify(settings.story || { sections: [] }, null, 2))
</script>

<AdminLayout>
  <h1 class="f-display text-3xl text-#EF4136 mb-6">Settings</h1>

  <form method="post" action="/admin/settings" class="bg-white rd-lg border border-#F5F0EB p-6 max-w-2xl">
    <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
    <input type="hidden" name="_method" value="PUT" />

    <h3 class="text-base fw600 text-#5C3D2E mb-4 uppercase tracking-wider">Brand & Location</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Restaurant Name</label>
        <input name="hero_title" value={settings.hero_title || 'FULALA'} class={input()} />
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Tagline</label>
        <input name="hero_subtitle" value={settings.hero_subtitle || 'Old School New Soul'} class={input()} />
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Address</label>
        <input name="address" value={settings.address || 'Kostečná 121/3, Prague 1'} class={input()} />
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Hours</label>
        <input name="hours" value={settings.hours || 'Mon–Sun 11:00–22:00'} class={input()} />
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Phone</label>
        <input name="phone" value={settings.phone || '+420 123 456 789'} class={input()} />
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Email</label>
        <input name="email" value={settings.email || 'ahoj@fulala.cz'} class={input()} />
      </div>
    </div>

    <h3 class="text-base fw600 text-#5C3D2E mb-4 uppercase tracking-wider">Menu Display</h3>
    <div class="mb-6">
      <label class="block text-xs fw600 text-#5C3D2E mb-1">Menu Layout</label>
      <select name="menu_layout" class={input({ class: 'max-w-xs' })}>
        <option value="standard-list" selected={settings.menu_layout === 'standard-list' || !settings.menu_layout}>Standard List</option>
        <option value="card-grid" selected={settings.menu_layout === 'card-grid'}>Card Grid</option>
      </select>
    </div>

    <h3 class="text-base fw600 text-#5C3D2E mb-4 uppercase tracking-wider">Currency</h3>
    <div class="grid grid-cols-2 gap-4 mb-6">
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Currency Code</label>
        <input name="currency" value={settings.currency || 'CZK'} class={input()} />
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Tax Rate (%)</label>
        <input name="tax_rate" value={settings.tax_rate || '0'} type="number" step="0.01" class={input()} />
      </div>
    </div>

    <h3 class="text-base fw600 text-#5C3D2E mb-4 uppercase tracking-wider">Story Content</h3>
    <div class="mb-6">
      <label class="block text-xs fw600 text-#5C3D2E mb-1">Story JSON (sections with title, body, image)</label>
      <textarea name="story" rows="8" class={input({ class: 'font-mono' })} placeholder={"{\"sections\":[{\"title\":\"\",\"body\":\"\",\"image\":\"\"}]}"}>{storyJson}</textarea>
    </div>

    <button type="submit" class={btn({ class: 'w-full' })}>Save Settings</button>
  </form>
</AdminLayout>
