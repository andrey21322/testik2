import httpClient from './client'
import type { AuthResponse, User } from '@/types'

export const authApi = {
  register(payload: {
    name: string
    email: string
    password: string
    password_confirmation: string
  }): Promise<AuthResponse> {
    return httpClient.post('/auth/register', payload).then((r) => r.data)
  },

  login(payload: { email: string; password: string }): Promise<AuthResponse> {
    return httpClient.post('/auth/login', payload).then((r) => r.data)
  },

  logout(): Promise<{ message: string }> {
    return httpClient.post('/auth/logout').then((r) => r.data)
  },

  me(): Promise<{ user: User }> {
    return httpClient.get('/auth/me').then((r) => r.data)
  },

  updateProfile(payload: Partial<Pick<User, 'name' | 'notifications_enabled'>>): Promise<{ user: User }> {
    return httpClient.put('/auth/profile', payload).then((r) => r.data)
  },
}
