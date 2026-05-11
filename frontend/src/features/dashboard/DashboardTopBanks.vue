<script setup lang="ts">
import { RouterLink } from 'vue-router'
import SkeletonCard from '@/components/ui/SkeletonCard.vue'
import type { Bank } from '@/types'

defineProps<{
  banks: Bank[]
  loading: boolean
}>()
</script>

<template>
  <div>
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Top Banks</h3>
      <RouterLink to="/banks" class="text-xs text-primary-600 hover:text-primary-700 font-medium">
        View all →
      </RouterLink>
    </div>

    <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <SkeletonCard v-for="i in 5" :key="i" :lines="1" />
    </div>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <RouterLink
        v-for="bank in banks"
        :key="bank.id"
        :to="`/banks/${bank.slug}`"
        class="card-hover p-4 block"
      >
        <div class="flex items-center gap-3 mb-2">
          <img
            v-if="bank.logo_url"
            :src="bank.logo_url"
            :alt="bank.name"
            class="w-8 h-8 rounded-lg object-contain bg-gray-50"
            loading="lazy"
            @error="($event.target as HTMLImageElement).style.display = 'none'"
          >
          <div v-else class="w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">
            {{ bank.name[0] }}
          </div>
          <div class="min-w-0">
            <p class="text-sm font-semibold text-gray-900 truncate">{{ bank.name }}</p>
          </div>
        </div>
        <div v-if="bank.rating" class="flex items-center gap-1">
          <svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
          <span class="text-xs text-gray-600 font-medium">{{ bank.rating.toFixed(1) }}</span>
        </div>
      </RouterLink>
    </div>
  </div>
</template>
