import httpClient from './client'
import type { CurrencyCode, Subscription } from '@/types'

export interface CreateSubscriptionPayload {
  bank_id?: number
  currency_code?: CurrencyCode
  email_notifications?: boolean
  threshold?: number
}

export interface UpdateSubscriptionPayload {
  email_notifications?: boolean
  threshold?: number
}

export const subscriptionsApi = {
  list(): Promise<{ data: Subscription[] }> {
    return httpClient.get('/subscriptions').then((r) => r.data)
  },

  create(payload: CreateSubscriptionPayload): Promise<{ data: Subscription }> {
    return httpClient.post('/subscriptions', payload).then((r) => r.data)
  },

  update(id: number, payload: UpdateSubscriptionPayload): Promise<{ data: Subscription }> {
    return httpClient.put(`/subscriptions/${id}`, payload).then((r) => r.data)
  },

  delete(id: number): Promise<void> {
    return httpClient.delete(`/subscriptions/${id}`).then(() => undefined)
  },
}
