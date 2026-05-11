import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useAuthStore } from '@/stores/auth'
import * as authApi from '@/api/auth'

vi.mock('@/api/auth', () => ({
  authApi: {
    login:         vi.fn(),
    register:      vi.fn(),
    logout:        vi.fn(),
    me:            vi.fn(),
    updateProfile: vi.fn(),
  },
}))

vi.mock('@/stores/toast', () => ({
  useToastStore: () => ({ add: vi.fn(), error: vi.fn(), success: vi.fn() }),
}))

describe('useAuthStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    localStorage.clear()
  })

  it('starts unauthenticated', () => {
    const store = useAuthStore()
    expect(store.isAuthenticated).toBe(false)
    expect(store.user).toBeNull()
  })

  it('sets session on login', async () => {
    const mockUser  = { id: 1, name: 'Test', email: 'test@example.com', notifications_enabled: true, created_at: '' }
    const mockToken = 'test-token-123'

    vi.mocked(authApi.authApi.login).mockResolvedValue({ user: mockUser, token: mockToken })

    const store = useAuthStore()
    await store.login('test@example.com', 'password')

    expect(store.user).toEqual(mockUser)
    expect(store.token).toBe(mockToken)
    expect(store.isAuthenticated).toBe(true)
    expect(localStorage.getItem('auth_token')).toBe(mockToken)
  })

  it('clears session on logout', async () => {
    vi.mocked(authApi.authApi.logout).mockResolvedValue({ message: 'ok' })

    const store = useAuthStore()
    store.setSession({ id: 1, name: 'Test', email: 'a@b.com', notifications_enabled: true, created_at: '' }, 'token')

    await store.logout()

    expect(store.user).toBeNull()
    expect(store.token).toBeNull()
    expect(store.isAuthenticated).toBe(false)
  })

  it('clears session if fetchMe fails', async () => {
    vi.mocked(authApi.authApi.me).mockRejectedValue(new Error('Unauthorized'))
    localStorage.setItem('auth_token', 'expired-token')

    const store = useAuthStore()
    store.token = 'expired-token'

    await store.fetchMe()

    expect(store.user).toBeNull()
    expect(store.token).toBeNull()
  })
})
