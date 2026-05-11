<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRatesStore } from '@/stores/rates'
import { RouterLink } from 'vue-router'
import ErrorState from '@/components/ui/ErrorState.vue'
import type { CurrencyCode } from '@/types'

const ratesStore = useRatesStore()

const sortBy    = ref<'avg_buy' | 'avg_sell' | 'currency'>('currency')
const sortOrder = ref<'asc' | 'desc'>('asc')

onMounted(async () => {
  await Promise.allSettled([
    ratesStore.fetchAllRates(),
    ratesStore.fetchNbuRates(),
  ])
})

const sorted = computed(() => {
  const data = [...ratesStore.allRates]

  return data.sort((a, b) => {
    let va: string | number = a.currency
    let vb: string | number = b.currency

    if (sortBy.value === 'avg_buy') {
      va = a.average?.avg_buy ?? 0
      vb = b.average?.avg_buy ?? 0
    } else if (sortBy.value === 'avg_sell') {
      va = a.average?.avg_sell ?? 0
      vb = b.average?.avg_sell ?? 0
    }

    const cmp = va < vb ? -1 : va > vb ? 1 : 0
    return sortOrder.value === 'asc' ? cmp : -cmp
  })
})

function toggleSort(col: typeof sortBy.value) {
  if (sortBy.value === col) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortBy.value   = col
    sortOrder.value = 'desc'
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="page-header flex items-start justify-between flex-wrap gap-3">
      <div>
        <h2 class="page-title">Exchange Rates</h2>
        <p class="page-subtitle">Live rates across all supported currencies</p>
      </div>
      <button class="btn-secondary" @click="ratesStore.fetchAllRates()">
        Refresh Rates
      </button>
    </div>

    <ErrorState v-if="ratesStore.error" :message="ratesStore.error" @retry="ratesStore.fetchAllRates()" />

    <div v-else class="card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-surface-border bg-surface-muted">
              <th class="px-5 py-3 text-left">
                <button class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700" @click="toggleSort('currency')">
                  Currency
                  <svg v-if="sortBy === 'currency'" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" :d="sortOrder === 'asc' ? 'M4.5 15.75l7.5-7.5 7.5 7.5' : 'M19.5 8.25l-7.5 7.5-7.5-7.5'" />
                  </svg>
                </button>
              </th>
              <th class="px-5 py-3 text-right">
                <button class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700 ml-auto" @click="toggleSort('avg_buy')">
                  Avg Buy
                  <svg v-if="sortBy === 'avg_buy'" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" :d="sortOrder === 'asc' ? 'M4.5 15.75l7.5-7.5 7.5 7.5' : 'M19.5 8.25l-7.5 7.5-7.5-7.5'" />
                  </svg>
                </button>
              </th>
              <th class="px-5 py-3 text-right">
                <button class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700 ml-auto" @click="toggleSort('avg_sell')">
                  Avg Sell
                  <svg v-if="sortBy === 'avg_sell'" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" :d="sortOrder === 'asc' ? 'M4.5 15.75l7.5-7.5 7.5 7.5' : 'M19.5 8.25l-7.5 7.5-7.5-7.5'" />
                  </svg>
                </button>
              </th>
              <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">NBU Rate</th>
              <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Min Buy</th>
              <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Max Sell</th>
              <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Banks</th>
              <th class="px-5 py-3" />
            </tr>
          </thead>
          <tbody class="divide-y divide-surface-border">
            <template v-if="ratesStore.loading">
              <tr v-for="i in 5" :key="i">
                <td v-for="j in 8" :key="j" class="px-5 py-4">
                  <div class="skeleton h-4 rounded" :class="j === 1 ? 'w-24' : 'w-16 ml-auto'" />
                </td>
              </tr>
            </template>
            <template v-else>
              <tr v-for="item in sorted" :key="item.currency" class="hover:bg-surface-muted transition-colors">
                <td class="px-5 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-primary-50 flex items-center justify-center text-primary-700 font-bold text-xs">
                      {{ item.currency }}
                    </div>
                    <div>
                      <div class="font-semibold text-gray-900">{{ item.currency }}</div>
                      <div class="text-xs text-gray-400">{{ item.label }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-5 py-4 text-right font-semibold text-success-text">
                  {{ item.average?.avg_buy?.toFixed(4) ?? '—' }}
                </td>
                <td class="px-5 py-4 text-right font-semibold text-danger-text">
                  {{ item.average?.avg_sell?.toFixed(4) ?? '—' }}
                </td>
                <td class="px-5 py-4 text-right text-gray-600">
                  {{ ratesStore.getNbuRate(item.currency as CurrencyCode)?.toFixed(4) ?? '—' }}
                </td>
                <td class="px-5 py-4 text-right text-gray-500 text-xs">
                  {{ item.average?.min_buy?.toFixed(2) ?? '—' }}
                </td>
                <td class="px-5 py-4 text-right text-gray-500 text-xs">
                  {{ item.average?.max_sell?.toFixed(2) ?? '—' }}
                </td>
                <td class="px-5 py-4 text-right text-gray-500 text-xs">
                  {{ item.average?.bank_count ?? 0 }}
                </td>
                <td class="px-5 py-4 text-right">
                  <RouterLink
                    :to="`/currencies/${item.currency}`"
                    class="text-xs text-primary-600 hover:text-primary-700 font-medium"
                  >
                    Details →
                  </RouterLink>
                </td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
