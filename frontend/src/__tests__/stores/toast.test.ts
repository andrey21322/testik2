import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useToastStore } from '@/stores/toast'

describe('useToastStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.useFakeTimers()
  })

  it('adds a toast', () => {
    const store = useToastStore()
    store.add({ type: 'success', title: 'Done', duration: 0 })
    expect(store.toasts).toHaveLength(1)
    expect(store.toasts[0].title).toBe('Done')
  })

  it('removes a toast by id', () => {
    const store = useToastStore()
    const id    = store.add({ type: 'info', title: 'Test', duration: 0 })
    store.remove(id)
    expect(store.toasts).toHaveLength(0)
  })

  it('auto-removes toast after duration', () => {
    const store = useToastStore()
    store.add({ type: 'success', title: 'Auto', duration: 3000 })
    expect(store.toasts).toHaveLength(1)
    vi.advanceTimersByTime(3001)
    expect(store.toasts).toHaveLength(0)
  })

  it('error() helper creates error toast', () => {
    const store = useToastStore()
    store.error('Oops', 'Something failed')
    expect(store.toasts[0].type).toBe('error')
    expect(store.toasts[0].title).toBe('Oops')
    expect(store.toasts[0].message).toBe('Something failed')
  })
})
