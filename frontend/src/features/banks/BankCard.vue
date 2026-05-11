<script setup lang="ts">
import { RouterLink } from 'vue-router'
import type { Bank } from '@/types'

defineProps<{ bank: Bank }>()
</script>

<template>
  <RouterLink :to="`/banks/${bank.slug}`" class="card-hover p-5 block group">
    <!-- Header -->
    <div class="flex items-start gap-4 mb-4">
      <img
        v-if="bank.logo_url"
        :src="bank.logo_url"
        :alt="bank.name"
        class="w-12 h-12 rounded-xl object-contain bg-gray-50 border border-surface-border p-1"
        loading="lazy"
        @error="($event.target as HTMLImageElement).style.display = 'none'"
      >
      <div v-else class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center text-primary-700 font-bold text-lg shrink-0">
        {{ bank.name[0] }}
      </div>
      <div class="flex-1 min-w-0">
        <h3 class="font-semibold text-gray-900 group-hover:text-primary-700 transition-colors truncate">
          {{ bank.name }}
        </h3>
        <div v-if="bank.rating" class="flex items-center gap-1 mt-0.5">
          <div class="flex">
            <svg
              v-for="i in 5"
              :key="i"
              :class="['w-3.5 h-3.5', i <= Math.round(bank.rating) ? 'text-yellow-400' : 'text-gray-200']"
              fill="currentColor"
              viewBox="0 0 20 20"
            >
              <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
            </svg>
          </div>
          <span class="text-xs text-gray-500">{{ bank.rating.toFixed(1) }}</span>
        </div>
      </div>
    </div>

    <!-- Description -->
    <p v-if="bank.description" class="text-sm text-gray-500 line-clamp-2 mb-4">
      {{ bank.description }}
    </p>

    <!-- Footer links -->
    <div class="flex items-center gap-3 text-xs text-gray-400">
      <span v-if="bank.phone" class="flex items-center gap-1">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
        </svg>
        {{ bank.phone }}
      </span>
      <a
        v-if="bank.website"
        :href="bank.website"
        class="flex items-center gap-1 hover:text-primary-600 transition-colors"
        target="_blank"
        rel="noopener noreferrer"
        @click.stop
      >
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
        Website
      </a>
    </div>
  </RouterLink>
</template>
