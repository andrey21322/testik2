import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { notificationsApi } from '@/api/notifications'
import type { Notification, PaginatedResponse } from '@/types'

export const useNotificationsStore = defineStore('notifications', () => {
  const page    = ref<PaginatedResponse<Notification> | null>(null)
  const loading = ref(false)

  const unreadCount = computed(() => {
    if (!page.value) return 0
    return page.value.data.filter((n) => !n.read_at).length
  })

  async function fetch(unreadOnly = false): Promise<void> {
    loading.value = true

    try {
      const res = await notificationsApi.list({ unread_only: unreadOnly })
      page.value  = res
    } finally {
      loading.value = false
    }
  }

  async function markRead(id: number): Promise<void> {
    await notificationsApi.markRead(id)

    if (page.value) {
      const n = page.value.data.find((item) => item.id === id)
      if (n) n.read_at = new Date().toISOString()
    }
  }

  async function markAllRead(): Promise<void> {
    await notificationsApi.markAllRead()

    if (page.value) {
      page.value.data.forEach((n) => {
        if (!n.read_at) n.read_at = new Date().toISOString()
      })
    }
  }

  return { page, loading, unreadCount, fetch, markRead, markAllRead }
})
