<script>
  import AdminLayout from './Layout.svelte'
  import { btn, input } from '../../lib/variants'

  let { items = [] } = $props()
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <h1 class="f-display text-3xl text-#EF4136 m-0">Gallery</h1>
  </div>

  <div class="bg-white rd-lg border border-#F5F0EB p-5 mb-6">
    <h3 class="text-base fw600 text-#5C3D2E mb-4">Upload Image</h3>
    <form method="post" action="/admin/gallery" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-end">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Image *</label><input class={input({ class: 'text-xs' })} type="file" name="image" accept="image/*" required /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Category</label><input class={input({ class: 'text-xs' })} name="category" value="general" required /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Title</label><input class={input({ class: 'text-xs' })} name="title" /></div>
      <button class={btn({ size: 'sm' })}>Upload</button>
    </form>
  </div>

  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    {#each items as item}
    <div class="bg-white rd-lg border border-#F5F0EB overflow-hidden hover:shadow-md transition-shadow">
      <img src={item.media?.url} alt={item.title || ''} class="w-full h-40 object-cover block" loading="lazy" />
      <div class="p-3">
        <div class="flex justify-between items-center">
          <div>
            <p class="text-xs text-#A8A29E m-0">{item.category}</p>
            {#if item.title}<p class="text-sm text-#5C3D2E fw600 m-0">{item.title}</p>{/if}
          </div>
          <form method="post" action={`/admin/gallery/${item.id}`}>
            <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
            <input type="hidden" name="_method" value="DELETE" />
            <button class="border-none bg-transparent text-red-500 text-sm cursor-pointer hover:opacity-70"
                    onclick={(e) => { if (!confirm('Delete image?')) e.preventDefault() }}>🗑️</button>
          </form>
        </div>
        {#if item.is_featured}
          <span class="bg-sky-50 text-sky-700 rd-md px-2 py-0.5 text-xs mt-2 inline-block">⭐ Featured</span>
        {/if}
      </div>
    </div>
    {/each}
  </div>

  {#if items.length === 0}
    <div class="text-center py-16 text-#A8A29E">No gallery images yet</div>
  {/if}
</AdminLayout>
