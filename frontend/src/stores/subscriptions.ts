import { defineStore } from 'pinia'
import { ref } from 'vue'
import { subscriptionsApi, type CreateSubscriptionPayload, type UpdateSubscriptionPayload } from '@/api/subscriptions'
import type { Subscription } from '@/types'

export const useSubscriptionsStore = defineStore('subscriptions', () => {
  const items   = ref<Subscription[]>([])
  const loading = ref(false)

  async function fetch(): Promise<void> {
    loading.value = true

    try {
      const res = await subscriptionsApi.list()
      items.value = res.data
    } finally {
      loading.value = false
    }
  }

  async function create(payload: CreateSubscriptionPayload): Promise<Subscription> {
    const res = await subscriptionsApi.create(payload)
    items.value.unshift(res.data)
    return res.data
  }

  async function update(id: number, payload: UpdateSubscriptionPayload): Promise<void> {
    const res = await subscriptionsApi.update(id, payload)
    const idx = items.value.findIndex((s) => s.id === id)

    if (idx !== -1) {
      items.value[idx] = res.data
    }
  }

  async function remove(id: number): Promise<void> {
    await subscriptionsApi.delete(id)
    items.value = items.value.filter((s) => s.id !== id)
  }

  return { items, loading, fetch, create, update, remove }
})
