<script>
  import { btn, input } from '../../lib/variants'

  let { flash = {}, errors = {} } = $props()
</script>

<div class="min-h-screen bg-#FFF8F0 flex items-center justify-center p-4">
  <div class="bg-white rd-lg border border-#F5F0EB p-8 max-w-sm w-full shadow-sm">
    <div class="text-center mb-6">
      <h1 class="f-display text-3xl text-#EF4136 mb-1">FULALA</h1>
      <p class="text-xs text-#A8A29E">Admin Panel</p>
    </div>
    <form method="post" action="/admin/login" class="flex flex-col gap-4">
      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content || ''} />
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1" for="l-email">Email</label>
        <input id="l-email" name="email" type="email" required class={input()} autofocus />
      </div>
      <div>
        <label class="block text-xs fw600 text-#5C3D2E mb-1" for="l-pw">Password</label>
        <input id="l-pw" name="password" type="password" required class={input()} />
      </div>
      <button type="submit" class={btn({ class: 'w-full' })}>Sign In</button>
    </form>
    {#if flash?.error}
      <p class="text-center text-#EF4136 text-xs mt-3">{flash.error}</p>
    {/if}
    {#if errors?.email}
      <p class="text-center text-#EF4136 text-xs mt-3">{errors.email}</p>
    {/if}
    <div class="text-center mt-5">
      <a href="/" class="text-xs text-#A8A29E no-underline hover:text-#5C3D2E transition">← Back to site</a>
    </div>
  </div>
</div>
