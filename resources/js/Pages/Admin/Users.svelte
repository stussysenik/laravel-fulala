<script>
  import AdminLayout from './Layout.svelte'
  import { btn, input } from '../../lib/variants'

  let { users = [], auth = {} } = $props()
  let addingUser = $state(false)
  let editingId = $state(null)

  let form = $state({ name: '', email: '', password: '', role: 'staff' })
</script>

<AdminLayout>
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <h1 class="f-display text-3xl text-#EF4136 m-0">Users & Staff</h1>
    <button class={btn({ size: 'sm' })} onclick={() => { addingUser = true; editingId = null; form = { name: '', email: '', password: '', role: 'staff' } }}>
      + Add User
    </button>
  </div>

  {#if addingUser}
  <div class="bg-white rd-lg border border-#F5F0EB p-5 mb-6">
    <h3 class="text-base fw600 text-#5C3D2E mb-4">{editingId ? 'Edit User' : 'New User'}</h3>
    <form method="post" action={editingId ? `/admin/users/${editingId}` : '/admin/users'} class="grid grid-cols-2 md:grid-cols-4 gap-3">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      {#if editingId}<input type="hidden" name="_method" value="PUT" />{/if}

      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Name *</label><input class={input({ class: 'text-xs' })} name="name" required bind:value={form.name} /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">Email *</label><input class={input({ class: 'text-xs' })} name="email" type="email" required bind:value={form.email} /></div>
      <div><label class="block text-xs fw600 text-#5C3D2E mb-1">{editingId ? 'New Password' : 'Password *'}</label><input class={input({ class: 'text-xs' })} name="password" type="password" required={!editingId} /></div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1">Role</label>
        <select name="role" class={input({ class: 'text-xs' })} bind:value={form.role}>
          <option value="staff">Staff</option>
          <option value="manager">Manager</option>
          <option value="owner">Owner</option>
        </select>
      </div>
      <div style="grid-column: span 4;" class="flex gap-3">
        <button type="submit" class={btn({ size: 'sm' })}>{editingId ? 'Update' : 'Save'}</button>
        <button type="button" class={btn({ variant: 'ghost', size: 'sm' })} onclick={() => { addingUser = false; editingId = null }}>Cancel</button>
      </div>
    </form>
  </div>
  {/if}

  <div class="bg-white rd-lg border border-#F5F0EB">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="border-b border-#F5F0EB bg-#FFF8F0">
            <th class="text-left px-4 py-3 text-xs fw600 text-#5C3D2E uppercase tracking-wider">Name</th>
            <th class="text-left px-4 py-3 text-xs fw600 text-#5C3D2E uppercase tracking-wider">Email</th>
            <th class="text-left px-4 py-3 text-xs fw600 text-#5C3D2E uppercase tracking-wider">Role</th>
            <th class="text-right px-4 py-3 text-xs fw600 text-#5C3D2E uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody>
          {#each users as user}
          <tr class="border-t border-#F5F0EB hover:bg-#FFF8F0/50">
            <td class="px-4 py-3 text-#1C1917 fw600">{user.name}</td>
            <td class="px-4 py-3 text-#57534E">{user.email}</td>
            <td class="px-4 py-3">
              <span class="text-xs rd-full px-2.5 py-1 fw500 {user.role === 'owner' ? 'bg-#EF4136/10 text-#EF4136' : user.role === 'manager' ? 'bg-amber-50 text-amber-700' : 'bg-sky-50 text-sky-700'}">
                {user.role}
              </span>
            </td>
            <td class="px-4 py-3 text-right">
              <button class="border-none bg-transparent text-#A8A29E text-xs pointer hover:text-#EF4136 mr-3"
                onclick={() => {
                  editingId = user.id; addingUser = true
                  form = { name: user.name, email: user.email, password: '', role: user.role }
                }}>Edit</button>
              {#if user.id !== auth?.user?.id}
              <form method="post" action={`/admin/users/${user.id}`} style="display:inline;">
                <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
                <input type="hidden" name="_method" value="DELETE" />
                <button class="border-none bg-transparent text-#A8A29E text-xs pointer hover:text-red-500" onclick={(e) => { if (!confirm('Delete user?')) e.preventDefault() }}>Remove</button>
              </form>
              {/if}
            </td>
          </tr>
          {/each}
          {#if users.length === 0}
          <tr><td colspan="4" class="px-4 py-8 text-center text-#A8A29E text-xs">No users yet</td></tr>
          {/if}
        </tbody>
      </table>
    </div>
  </div>
</AdminLayout>
