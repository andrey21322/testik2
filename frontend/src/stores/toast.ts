import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Toast } from '@/types'

export const useToastStore = defineStore('toast', () => {
  const toasts = ref<Toast[]>([])

  function add(toast: Omit<Toast, 'id'>): string {
    const id = crypto.randomUUID()

    toasts.value.push({ ...toast, id })

    const duration = toast.duration ?? 5000

    if (duration > 0) {
      setTimeout(() => remove(id), duration)
    }

    return id
  }

  function remove(id: string): void {
    toasts.value = toasts.value.filter((t) => t.id !== id)
  }

  function success(title: string, message?: string): void {
    add({ type: 'success', title, message })
  }

  function error(title: string, message?: string): void {
    add({ type: 'error', title, message, duration: 8000 })
  }

  function warning(title: string, message?: string): void {
    add({ type: 'warning', title, message })
  }

  function info(title: string, message?: string): void {
    add({ type: 'info', title, message })
  }

  return { toasts, add, remove, success, error, warning, info }
})
