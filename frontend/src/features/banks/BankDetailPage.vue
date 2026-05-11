<script setup lang="ts">
import { onMounted } from 'vue'
import { useBanksStore } from '@/stores/banks'
import SkeletonCard from '@/components/ui/SkeletonCard.vue'
import ErrorState from '@/components/ui/ErrorState.vue'
import BankRatesTable from './BankRatesTable.vue'
import BankBranchesMap from './BankBranchesMap.vue'

const props = defineProps<{ slug: string }>()

const banksStore = useBanksStore()

onMounted(() => banksStore.fetchBank(props.slug))
</script>

<template>
  <div class="space-y-6">
    <!-- Loading -->
    <template v-if="banksStore.loading">
      <SkeletonCard :lines="5" />
    </template>

    <!-- Error -->
    <ErrorState
      v-else-if="banksStore.error"
      :message="banksStore.error"
      @retry="banksStore.fetchBank(slug)"
    />

    <!-- Content -->
    <template v-else-if="banksStore.current">
      <!-- Header -->
      <div class="card p-6">
        <div class="flex items-start gap-5 flex-wrap">
          <img
            v-if="banksStore.current.logo_url"
            :src="banksStore.current.logo_url"
            :alt="banksStore.current.name"
            class="w-16 h-16 rounded-2xl object-contain bg-gray-50 border border-surface-border p-2"
          >
          <div v-else class="w-16 h-16 rounded-2xl bg-primary-100 flex items-center justify-center text-primary-700 font-bold text-2xl">
            {{ banksStore.current.name[0] }}
          </div>
          <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold text-gray-900">{{ banksStore.current.name }}</h2>
            <p v-if="banksStore.current.description" class="mt-1 text-gray-500 text-sm max-w-2xl">
              {{ banksStore.current.description }}
            </p>
            <div class="flex flex-wrap gap-4 mt-3 text-sm text-gray-500">
              <a v-if="banksStore.current.website" :href="banksStore.current.website" target="_blank" class="flex items-center gap-1 hover:text-primary-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                {{ banksStore.current.website }}
              </a>
              <span v-if="banksStore.current.phone" class="flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                {{ banksStore.current.phone }}
              </span>
              <span v-if="banksStore.current.email" class="flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                {{ banksStore.current.email }}
              </span>
            </div>
          </div>
          <div v-if="banksStore.current.rating" class="text-center">
            <div class="text-3xl font-bold text-yellow-500">{{ banksStore.current.rating.toFixed(1) }}</div>
            <div class="text-xs text-gray-400">Rating</div>
          </div>
        </div>
      </div>

      <!-- Exchange Rates Table -->
      <BankRatesTable :rates="banksStore.current.rates" />

      <!-- Branches Map -->
      <BankBranchesMap :branches="banksStore.current.branches" :bank-name="banksStore.current.name" />
    </template>
  </div>
</template>
