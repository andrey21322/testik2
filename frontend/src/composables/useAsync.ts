import { ref } from 'vue'
import type { Ref } from 'vue'

export interface AsyncState<T> {
  data: Ref<T | null>
  loading: Ref<boolean>
  error: Ref<string | null>
  execute: (...args: unknown[]) => Promise<void>
  reset: () => void
}

export function useAsync<T>(
  fn: (...args: unknown[]) => Promise<T>,
  options: { immediate?: boolean } = {},
): AsyncState<T> {
  const data    = ref<T | null>(null) as Ref<T | null>
  const loading = ref(false)
  const error   = ref<string | null>(null)

  async function execute(...args: unknown[]): Promise<void> {
    loading.value = true
    error.value   = null

    try {
      data.value = await fn(...args)
    } catch (e) {
      error.value = e instanceof Error ? e.message : 'An error occurred.'
    } finally {
      loading.value = false
    }
  }

  function reset(): void {
    data.value    = null
    loading.value = false
    error.value   = null
  }

  if (options.immediate) {
    void execute()
  }

  return { data, loading, error, execute, reset }
}
