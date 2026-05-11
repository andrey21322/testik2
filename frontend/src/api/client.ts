import axios from 'axios'
import type { AxiosInstance, AxiosRequestConfig } from 'axios'
import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'

const BASE_URL = '/api/v1'

export const httpClient: AxiosInstance = axios.create({
  baseURL: BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
})

// ─── Request interceptor — inject Bearer token ────────────────────────────────

httpClient.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')

  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }

  return config
})

// ─── Response interceptor — unified error handling ────────────────────────────

httpClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (!error.response) {
      // Network error / timeout
      useToastStore().add({
        type: 'error',
        title: 'Network Error',
        message: 'Unable to reach the server. Check your connection.',
      })
      return Promise.reject(error)
    }

    const { status } = error.response

    if (status === 401) {
      const authStore = useAuthStore()
      authStore.clearSession()
      window.location.href = '/login'
    }

    if (status === 429) {
      useToastStore().add({
        type: 'warning',
        title: 'Rate Limited',
        message: 'Too many requests. Please wait a moment.',
      })
    }

    if (status >= 500) {
      useToastStore().add({
        type: 'error',
        title: 'Server Error',
        message: 'Something went wrong on our end. Please try again.',
      })
    }

    return Promise.reject(error)
  },
)

// ─── Cancellable request helper ───────────────────────────────────────────────

export function createCancellable() {
  const controller = new AbortController()

  const request = <T>(config: AxiosRequestConfig): Promise<T> => {
    return httpClient
      .request<T>({ ...config, signal: controller.signal })
      .then((res) => res.data)
  }

  const cancel = () => controller.abort()

  return { request, cancel }
}

export default httpClient
