import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest'
import { ref, nextTick } from 'vue'
import { useDebounce } from '@/composables/useDebounce'

describe('useDebounce', () => {
  beforeEach(() => {
    vi.useFakeTimers()
  })

  afterEach(() => {
    vi.useRealTimers()
  })

  it('returns initial value immediately', () => {
    const source    = ref('initial')
    const debounced = useDebounce(source, 300)
    expect(debounced.value).toBe('initial')
  })

  it('delays value update', async () => {
    const source    = ref('first')
    const debounced = useDebounce(source, 300)

    source.value = 'second'
    // Vue watcher runs in a microtask — flush it so setTimeout is registered
    await nextTick()
    expect(debounced.value).toBe('first')

    vi.advanceTimersByTime(300)
    await nextTick()
    expect(debounced.value).toBe('second')
  })

  it('debounces rapid updates — only last value wins', async () => {
    const source    = ref('a')
    const debounced = useDebounce(source, 300)

    source.value = 'b'
    await nextTick()
    vi.advanceTimersByTime(100)

    source.value = 'c'
    await nextTick()
    vi.advanceTimersByTime(100)

    source.value = 'final'
    await nextTick()

    // full delay has not elapsed yet — still old value
    expect(debounced.value).toBe('a')

    vi.advanceTimersByTime(300)
    await nextTick()

    expect(debounced.value).toBe('final')
  })
})
