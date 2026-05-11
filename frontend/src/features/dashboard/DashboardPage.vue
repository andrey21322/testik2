<script setup lang="ts">
import { onMounted } from 'vue'
import { useRatesStore } from '@/stores/rates'
import { useBanksStore } from '@/stores/banks'
import DashboardRateCard from './DashboardRateCard.vue'
import DashboardTopBanks from './DashboardTopBanks.vue'
import SkeletonCard from '@/components/ui/SkeletonCard.vue'
import ErrorState from '@/components/ui/ErrorState.vue'
import type { CurrencyCode } from '@/types'

const ratesStore = useRatesStore()
const banksStore = useBanksStore()

const currencies: CurrencyCode[] = ['USD', 'EUR', 'GBP', 'CHF', 'PLN']

onMounted(async () => {
  await Promise.allSettled([
    ratesStore.fetchAllRates(),
    ratesStore.fetchNbuRates(),
    banksStore.fetchBanks({ sort: 'rating', order: 'desc', per_page: 5 }),
  ])
})

async function reload() {
  await Promise.allSettled([
    ratesStore.fetchAllRates(),
    ratesStore.fetchNbuRates(),
    banksStore.fetchBanks({ sort: 'rating', order: 'desc', per_page: 5 }),
  ])
}
</script>

<template>
  <div class="space-y-6">
    <div class="page-header">
      <h2 class="page-title">Dashboard</h2>
      <p class="page-subtitle">Live exchange rates and market overview</p>
    </div>

    <!-- Rate Cards -->
    <div>
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Live Rates</h3>
        <button class="btn-ghost text-xs" @click="reload">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Refresh
        </button>
      </div>

      <ErrorState
        v-if="ratesStore.error"
        :message="ratesStore.error"
        @retry="reload"
      />

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
        <template v-if="ratesStore.loading">
          <SkeletonCard v-for="i in 5" :key="i" :lines="2" />
        </template>
        <template v-else>
          <DashboardRateCard
            v-for="code in currencies"
            :key="code"
            :currency-code="code"
            :rates="ratesStore.getRatesForCurrency(code)"
            :nbu-rate="ratesStore.getNbuRate(code)"
          />
        </template>
      </div>
    </div>

    <!-- Top banks -->
    <DashboardTopBanks
      :banks="banksStore.banks?.data ?? []"
      :loading="banksStore.loading"
    />
  </div>
</template>
