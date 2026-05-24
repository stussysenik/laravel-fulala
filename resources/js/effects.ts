// effects.ts — composable side-effect utilities for Svelte + XState
// Provides structured effect handling compatible with XState actors

/**
 * Create a debounced effect that fires only after `ms` of inactivity
 */
export function debounce<T extends (...args: any[]) => any>(fn: T, ms: number): T {
    let timer: ReturnType<typeof setTimeout>
    return ((...args: any[]) => {
        clearTimeout(timer)
        timer = setTimeout(() => fn(...args), ms)
    }) as unknown as T
}

/**
 * Create a throttled effect that fires at most every `ms`
 */
export function throttle<T extends (...args: any[]) => any>(fn: T, ms: number): T {
    let last = 0
    return ((...args: any[]) => {
        const now = Date.now()
        if (now - last >= ms) { last = now; fn(...args) }
    }) as unknown as T
}

/**
 * Simple effect runner for cleanup-aware side effects (compatible pattern with runes)
 */
export function effect(fn: () => (void | (() => void))): () => void {
    const cleanup = fn()
    return typeof cleanup === 'function' ? cleanup : () => {}
}

/**
 * Create a stateful value with subscription — bridges XState and Svelte runes
 */
export function fromPromise<T>(promise: Promise<T>, initial: T): { value: T; loading: boolean; error: any } {
    const state = { value: initial, loading: true, error: null }
    promise.then(v => { state.value = v; state.loading = false }).catch(e => { state.error = e; state.loading = false })
    return state
}
