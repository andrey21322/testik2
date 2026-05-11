<script setup lang="ts">
import { useRoute } from 'vue-router'

defineEmits<{ 'toggle-sidebar': [] }>()

const route = useRoute()
</script>

<template>
  <header class="h-16 flex items-center gap-4 px-4 sm:px-6 bg-white border-b border-surface-border sticky top-0 z-20">
    <button
      class="lg:hidden btn-ghost p-2 -ml-2"
      aria-label="Open sidebar"
      @click="$emit('toggle-sidebar')"
    >
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
      </svg>
    </button>

    <div class="flex-1">
      <h1 class="text-base font-semibold text-gray-900">{{ route.meta.title }}</h1>
    </div>

    <div class="text-xs text-gray-400">
      Exchange Rate Monitor
    </div>
  </header>
</template>
