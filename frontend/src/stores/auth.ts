import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authApi } from '@/api/auth'
import type { User } from '@/types'

export const useAuthStore = defineStore('auth', () => {
  const user  = ref<User | null>(null)
  const token = ref<string | null>(localStorage.getItem('auth_token'))

  const isAuthenticated = computed(() => token.value !== null && user.value !== null)

  function setSession(newUser: User, newToken: string): void {
    user.value  = newUser
    token.value = newToken
    localStorage.setItem('auth_token', newToken)
  }

  function clearSession(): void {
    user.value  = null
    token.value = null
    localStorage.removeItem('auth_token')
  }

  async function fetchMe(): Promise<void> {
    if (!token.value) return

    try {
      const { user: me } = await authApi.me()
      user.value = me
    } catch {
      clearSession()
    }
  }

  async function login(email: string, password: string): Promise<void> {
    const response = await authApi.login({ email, password })
    setSession(response.user, response.token)
  }

  async function register(
    name: string,
    email: string,
    password: string,
    passwordConfirmation: string,
  ): Promise<void> {
    const response = await authApi.register({
      name,
      email,
      password,
      password_confirmation: passwordConfirmation,
    })
    setSession(response.user, response.token)
  }

  async function logout(): Promise<void> {
    try {
      await authApi.logout()
    } finally {
      clearSession()
    }
  }

  async function updateProfile(payload: Partial<Pick<User, 'name' | 'notifications_enabled'>>): Promise<void> {
    const { user: updated } = await authApi.updateProfile(payload)
    user.value = updated
  }

  return {
    user,
    token,
    isAuthenticated,
    setSession,
    clearSession,
    fetchMe,
    login,
    register,
    logout,
    updateProfile,
  }
})
