<script setup lang="ts">
defineProps<{
  message?: string
  retryable?: boolean
}>()

defineEmits<{ retry: [] }>()
</script>

<template>
  <div class="flex flex-col items-center justify-center py-16 text-center">
    <div class="w-16 h-16 rounded-2xl bg-danger-light flex items-center justify-center mb-4">
      <svg class="w-8 h-8 text-danger" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
      </svg>
    </div>
    <h3 class="text-base font-semibold text-gray-900">Something went wrong</h3>
    <p class="mt-1 text-sm text-gray-500 max-w-sm">
      {{ message ?? 'An error occurred while loading data. Please try again.' }}
    </p>
    <button
      v-if="retryable !== false"
      class="btn-secondary mt-4"
      @click="$emit('retry')"
    >
      Try again
    </button>
  </div>
</template>
