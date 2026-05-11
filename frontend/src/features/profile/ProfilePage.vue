<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'

const authStore = useAuthStore()
const toast     = useToastStore()
const router    = useRouter()

const name                  = ref(authStore.user?.name ?? '')
const notificationsEnabled  = ref(authStore.user?.notifications_enabled ?? true)
const loading               = ref(false)
const logoutLoading         = ref(false)

async function save() {
  loading.value = true

  try {
    await authStore.updateProfile({
      name:                   name.value,
      notifications_enabled:  notificationsEnabled.value,
    })
    toast.success('Profile saved', 'Your changes have been saved.')
  } catch {
    toast.error('Save failed', 'Please try again.')
  } finally {
    loading.value = false
  }
}

async function logout() {
  logoutLoading.value = true

  try {
    await authStore.logout()
    await router.push('/login')
  } finally {
    logoutLoading.value = false
  }
}
</script>

<template>
  <div class="space-y-6 max-w-lg">
    <div class="page-header">
      <h2 class="page-title">Profile</h2>
      <p class="page-subtitle">Manage your account settings</p>
    </div>

    <form class="card p-6 space-y-5" @submit.prevent="save">
      <div>
        <label class="label">Full Name</label>
        <input v-model="name" type="text" class="input">
      </div>

      <div>
        <label class="label">Email</label>
        <input :value="authStore.user?.email" type="email" class="input bg-gray-50" disabled>
        <p class="mt-1 text-xs text-gray-400">Email cannot be changed.</p>
      </div>

      <div class="flex items-center justify-between py-2">
        <div>
          <p class="text-sm font-medium text-gray-900">Email Notifications</p>
          <p class="text-xs text-gray-500">Receive rate change alerts via email</p>
        </div>
        <button
          type="button"
          :class="[
            'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2',
            notificationsEnabled ? 'bg-primary-600' : 'bg-gray-200',
          ]"
          @click="notificationsEnabled = !notificationsEnabled"
        >
          <span
            :class="[
              'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
              notificationsEnabled ? 'translate-x-5' : 'translate-x-0',
            ]"
          />
        </button>
      </div>

      <button type="submit" class="btn-primary w-full" :disabled="loading">
        {{ loading ? 'Saving...' : 'Save Changes' }}
      </button>
    </form>

    <!-- Danger zone -->
    <div class="card p-6 border-danger/30">
      <h3 class="text-sm font-semibold text-gray-900 mb-3">Account Actions</h3>
      <button class="btn-danger" :disabled="logoutLoading" @click="logout">
        {{ logoutLoading ? 'Signing out...' : 'Sign Out' }}
      </button>
    </div>
  </div>
</template>
