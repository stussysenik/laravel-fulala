<script>
  import AdminLayout from './Layout.svelte'
  import { btn, input } from '../../lib/variants'

  let { categories = [] } = $props()
  let addingItem = $state(false)
  let editingId = $state(null)
  let addingCategory = $state(false)

  let form = $state({
    category_id: categories[0]?.id || '',
    name: '', name_local: '', name_chinese: '', description: '',
    price: 0, item_code: '', is_available: true, is_featured: false,
    is_sweet: false, is_gluten_free: false, sort_order: 0,
    allergen_codes: '', dietary_tags: '', quantity: '',
  })
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <h1 class="f-display text-3xl text-#EF4136 m-0">Menu Items</h1>
    <div class="flex gap-2">
      <button class={btn({ variant: 'outline', size: 'sm' })} onclick={() => addingCategory = !addingCategory}>
        {addingCategory ? 'Cancel' : '+ Category'}
      </button>
      <button class={btn({ size: 'sm' })} onclick={() => { addingItem = true; editingId = null }}>
        + Add Item
      </button>
    </div>
  </div>

  {#if addingCategory}
  <div class="bg-white rd-lg border border-#F5F0EB p-5 mb-6">
    <h3 class="text-base fw600 text-#5C3D2E mb-4">New Category</h3>
    <form method="post" action="/admin/categories" class="flex flex-wrap gap-3 items-end">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Name</label><input class={input({ class: 'text-xs' })} name="name" required /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Name (CZ)</label><input class={input({ class: 'text-xs' })} name="name_local" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Slug</label><input class={input({ class: 'text-xs' })} name="slug" required /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Order</label><input class={input({ class: 'text-xs w-16' })} type="number" name="sort_order" value="0" /></div>
      <button class={btn({ size: 'sm' })}>Save</button>
    </form>
  </div>
  {/if}

  {#if addingItem}
  <div class="bg-white rd-lg border border-#F5F0EB p-5 mb-6">
    <h3 class="text-base fw600 text-#5C3D2E mb-4">{editingId ? 'Edit Item' : 'New Item'}</h3>
    <form method="post" action={editingId ? `/admin/menu/${editingId}` : '/admin/menu'} enctype="multipart/form-data" class="grid grid-cols-2 md:grid-cols-4 gap-3">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      {#if editingId}<input type="hidden" name="_method" value="PUT" />{/if}

      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Category</label>
        <select name="category_id" class={input({ class: 'text-xs' })} required>
          {#each categories as c}<option value={c.id}>{c.name}</option>{/each}
        </select>
      </div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Name *</label><input class={input({ class: 'text-xs' })} name="name" required /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Name (CZ)</label><input class={input({ class: 'text-xs' })} name="name_local" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">价格</label><input class={input({ class: 'text-xs' })} name="name_chinese" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Price (Kč) *</label><input class={input({ class: 'text-xs' })} type="number" name="price" required min="0" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Code</label><input class={input({ class: 'text-xs' })} name="item_code" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Qty</label><input class={input({ class: 'text-xs' })} name="quantity" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Sort Order</label><input class={input({ class: 'text-xs' })} type="number" name="sort_order" value="0" /></div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Image</label>
        <input class={input({ class: 'text-xs' })} type="file" name="image" accept="image/*" />
      </div>
      <div class="flex self-end gap-3 mb-2" style="grid-column: span 4;">
        <label class="text-xs text-#5C3D2E flex items-center gap-1"><input type="checkbox" name="is_available" value="1" checked /> Available</label>
        <label class="text-xs text-#5C3D2E flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" /> Featured</label>
        <label class="text-xs text-#5C3D2E flex items-center gap-1"><input type="checkbox" name="is_sweet" value="1" /> Sweet</label>
        <label class="text-xs text-#5C3D2E flex items-center gap-1"><input type="checkbox" name="is_gluten_free" value="1" /> GF</label>
      </div>
      <div style="grid-column: span 2;">
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Description</label>
        <textarea class={input({ class: 'text-xs' })} name="description" rows="2"></textarea>
      </div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Allergen codes</label><input class={input({ class: 'text-xs' })} name="allergen_codes" placeholder="1, 3, 6" /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Dietary tags</label><input class={input({ class: 'text-xs' })} name="dietary_tags" placeholder="vegetarian, halal" /></div>
      <div style="grid-column: span 4;" class="flex gap-3">
        <button type="submit" class={btn({ size: 'sm' })}>{editingId ? 'Update' : 'Save'}</button>
        <button type="button" class={btn({ variant: 'ghost', size: 'sm' })} onclick={() => { addingItem = false; editingId = null }}>Cancel</button>
      </div>
    </form>
  </div>
  {/if}

  <div class="flex flex-col gap-5">
    {#each categories as category}
    <div class="bg-white rd-lg border border-#F5F0EB p-5">
      <div class="flex justify-between items-center mb-4">
        <div>
          <h2 class="text-lg fw600 text-#5C3D2E m-0">{category.name}</h2>
          {#if category.name_local}<span class="text-xs text-#EF4136">{category.name_local}</span>{/if}
        </div>
        <span class="text-xs text-#A8A29E">{category.menu_items?.length || 0} items</span>
      </div>

      {#if category.menu_items?.length > 0}
      <div>
        {#each category.menu_items as item, idx}
        <div class="flex justify-between items-center py-2.5 border-t border-#F5F0EB text-sm">
          <div class="flex items-center gap-3">
            {#if item.image_url}
              <img src={item.image_url} alt={item.name} class="w-10 h-10 rd-md object-cover flex-shrink-0" loading="lazy" />
            {/if}
            <div>
              <div class="flex items-center gap-2">
                <span class="{item.is_available ? 'text-#1C1917' : 'text-#A8A29E line-through'} fw600">{item.name}</span>
                {#if item.item_code}<span class="text-#A8A29E text-xs">#{item.item_code}</span>{/if}
                <span class="text-base fw700 text-#EF4136">{item.price} Kč</span>
              </div>
              <div class="flex flex-wrap gap-1 mt-0.5">
                {#if item.is_gluten_free}<span class="bg-emerald-50 text-emerald-700 rd-md px-2 py-0.5 text-xs">GF</span>{/if}
                {#if item.is_featured}<span class="bg-sky-50 text-sky-700 rd-md px-2 py-0.5 text-xs">⭐</span>{/if}
                {#if item.is_sweet}<span class="bg-#FEE2E2 text-#EF4136 rd-md px-2 py-0.5 text-xs">Sweet</span>{/if}
                {#each item.dietary_tags || [] as tag}<span class="bg-#FCEBDC text-#5C3D2E rd-md px-2 py-0.5 text-xs">{tag}</span>{/each}
                {#each item.allergen_codes || [] as code}<span class="bg-amber-50 text-amber-700 rd-full px-2 py-0.5 text-2xs fw600">{code}</span>{/each}
              </div>
            </div>
          </div>
          <div class="flex gap-2">
            <form method="post" action={`/admin/menu/${item.id}/toggle`} style="display:inline;">
              <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
              <input type="hidden" name="_method" value="PATCH" />
              <button class="border-none bg-transparent text-xs pointer {item.is_available ? 'text-emerald-600' : 'text-red-600'}">
                {item.is_available ? 'On' : 'Off'}
              </button>
            </form>
            <button class="border-none bg-transparent text-#A8A29E text-xs pointer hover:text-#EF4136" onclick={() => { editingId = item.id; addingItem = true }}>✏️</button>
            <form method="post" action={`/admin/menu/${item.id}`} style="display:inline;">
              <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
              <input type="hidden" name="_method" value="DELETE" />
              <button class="border-none bg-transparent text-#A8A29E text-xs pointer hover:text-red-500" onclick={(e) => { if (!confirm('Delete?')) e.preventDefault() }}>🗑️</button>
            </form>
          </div>
        </div>
        {/each}
      </div>
      {:else}
      <p class="text-xs text-#A8A29E">No items in this category</p>
      {/if}
    </div>
    {/each}
  </div>
</AdminLayout>
