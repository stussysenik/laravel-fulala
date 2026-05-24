<script>
  import { toast } from '../lib/variants'

  let { message = '', type = 'success' } = $props()
  let visible = $state(true)

  $effect(() => {
    const t = setTimeout(() => visible = false, 4000)
    return () => clearTimeout(t)
  })
</script>

{#if visible && message}
  <div class={toast({ variant: type })}>
    {message}
  </div>
{/if}
