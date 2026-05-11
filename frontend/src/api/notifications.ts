import httpClient from './client'
import type { Notification, PaginatedResponse } from '@/types'

export const notificationsApi = {
  list(params: { unread_only?: boolean; page?: number } = {}): Promise<PaginatedResponse<Notification>> {
    return httpClient.get('/notifications', { params }).then((r) => r.data)
  },

  markRead(id: number): Promise<{ data: Notification }> {
    return httpClient.post(`/notifications/${id}/read`).then((r) => r.data)
  },

  markAllRead(): Promise<{ message: string }> {
    return httpClient.post('/notifications/read-all').then((r) => r.data)
  },
}
