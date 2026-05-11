<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'
import type { AxiosError } from 'axios'

const router    = useRouter()
const authStore = useAuthStore()
const toast     = useToastStore()

const email    = ref('')
const password = ref('')
const loading  = ref(false)
const errors   = ref<Record<string, string[]>>({})

async function submit() {
  loading.value = true
  errors.value  = {}

  try {
    await authStore.login(email.value, password.value)
    toast.success('Welcome back!', 'You have been signed in successfully.')
    await router.push((router.currentRoute.value.query.redirect as string) ?? '/')
  } catch (e) {
    const err = e as AxiosError<{ errors: Record<string, string[]>; message: string }>

    if (err.response?.status === 422) {
      errors.value = err.response.data?.errors ?? {}
    } else {
      toast.error('Sign in failed', err.response?.data?.message ?? 'Please try again.')
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-surface-muted px-4">
    <div class="w-full max-w-sm">
      <!-- Logo -->
      <div class="text-center mb-8">
        <div class="w-12 h-12 rounded-2xl bg-primary-600 flex items-center justify-center mx-auto mb-4">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Sign In</h1>
        <p class="mt-1 text-sm text-gray-500">Access your Exchange Monitor account</p>
      </div>

      <form class="card p-6 space-y-4" novalidate @submit.prevent="submit">
        <div>
          <label for="email" class="label">Email</label>
          <input
            id="email"
            v-model="email"
            type="email"
            class="input"
            :class="{ 'border-danger': errors.email }"
            placeholder="you@example.com"
            autocomplete="email"
            required
          >
          <p v-if="errors.email" class="mt-1 text-xs text-danger">{{ errors.email[0] }}</p>
        </div>

        <div>
          <label for="password" class="label">Password</label>
          <input
            id="password"
            v-model="password"
            type="password"
            class="input"
            :class="{ 'border-danger': errors.password }"
            placeholder="••••••••"
            autocomplete="current-password"
            required
          >
          <p v-if="errors.password" class="mt-1 text-xs text-danger">{{ errors.password[0] }}</p>
        </div>

        <button type="submit" class="btn-primary w-full" :disabled="loading">
          <svg v-if="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          {{ loading ? 'Signing in...' : 'Sign In' }}
        </button>

        <p class="text-center text-sm text-gray-500">
          Don't have an account?
          <RouterLink to="/register" class="text-primary-600 hover:text-primary-700 font-medium">
            Create one
          </RouterLink>
        </p>
      </form>
    </div>
  </div>
</template>
