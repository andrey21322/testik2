<script setup lang="ts">
import { onMounted } from 'vue'
import { useNotificationsStore } from '@/stores/notifications'
import { useToastStore } from '@/stores/toast'
import EmptyState from '@/components/ui/EmptyState.vue'

const notifyStore = useNotificationsStore()
const toast       = useToastStore()

onMounted(() => notifyStore.fetch())

async function markAllRead() {
  try {
    await notifyStore.markAllRead()
    toast.success('All notifications marked as read')
  } catch {
    toast.error('Failed to mark notifications')
  }
}

function formatDate(date: string): string {
  return new Intl.DateTimeFormat('uk-UA', {
    day:    '2-digit',
    month:  '2-digit',
    year:   'numeric',
    hour:   '2-digit',
    minute: '2-digit',
  }).format(new Date(date))
}
</script>

<template>
  <div class="space-y-6 max-w-2xl">
    <div class="page-header flex items-start justify-between">
      <div>
        <h2 class="page-title">Notifications</h2>
        <p class="page-subtitle">Your rate change alerts</p>
      </div>
      <button
        v-if="notifyStore.unreadCount > 0"
        class="btn-secondary text-sm"
        @click="markAllRead"
      >
        Mark all as read
      </button>
    </div>

    <div v-if="notifyStore.loading" class="space-y-3">
      <div v-for="i in 5" :key="i" class="skeleton h-20 rounded-2xl" />
    </div>

    <EmptyState
      v-else-if="!notifyStore.page?.data?.length"
      title="No notifications"
      description="You'll see rate change alerts here when they occur."
      icon="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
    />

    <div v-else class="space-y-2">
      <div
        v-for="notification in notifyStore.page?.data ?? []"
        :key="notification.id"
        :class="['card p-4 cursor-pointer hover:shadow-card-hover transition-shadow', !notification.read_at ? 'border-l-4 border-l-primary-500' : '']"
        @click="notifyStore.markRead(notification.id)"
      >
        <div class="flex items-start gap-3">
          <div :class="['w-2 h-2 rounded-full mt-2 shrink-0', notification.read_at ? 'bg-gray-200' : 'bg-primary-500']" />
          <div class="flex-1 min-w-0">
            <p :class="['text-sm', notification.read_at ? 'text-gray-600' : 'font-semibold text-gray-900']">
              {{ notification.title }}
            </p>
            <p class="text-sm text-gray-500 mt-0.5">{{ notification.body }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ formatDate(notification.created_at) }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
