<script setup lang="ts">
import { onMounted, ref, watch, computed } from 'vue'
import { useRatesStore } from '@/stores/rates'
import { useDateRange } from '@/composables/useDateRange'
import CurrencyChart from './CurrencyChart.vue'
import ErrorState from '@/components/ui/ErrorState.vue'
import RateBadge from '@/components/ui/RateBadge.vue'
import type { CurrencyCode, CurrencyStatistics } from '@/types'

const props = defineProps<{ code: string }>()

const ratesStore = useRatesStore()
const { preset, from, to, setPreset } = useDateRange('30d')

const stats   = ref<CurrencyStatistics | null>(null)
const loading = ref(false)
const error   = ref<string | null>(null)

const currency = computed(() => props.code.toUpperCase() as CurrencyCode)
const currentRates = computed(() => ratesStore.getRatesForCurrency(currency.value))

async function loadStats() {
  loading.value = true
  error.value   = null

  try {
    stats.value = await ratesStore.fetchStatistics(currency.value, from.value, to.value)
  } catch (e) {
    error.value = 'Failed to load statistics.'
  } finally {
    loading.value = false
  }
}

watch([from, to], () => loadStats())

onMounted(async () => {
  await Promise.allSettled([
    ratesStore.fetchAllRates([currency.value]),
    ratesStore.fetchNbuRates(),
    loadStats(),
  ])
})
</script>

<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header flex items-start justify-between flex-wrap gap-3">
      <div>
        <h2 class="page-title">{{ currency }} / UAH</h2>
        <p class="page-subtitle">Historical rates and current market overview</p>
      </div>
    </div>

    <!-- Summary cards -->
    <div v-if="currentRates" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      <div class="card p-4 text-center">
        <p class="text-xs text-gray-400 mb-1">Avg Buy</p>
        <p class="text-xl font-bold text-success-text">{{ currentRates.average?.avg_buy?.toFixed(4) ?? '—' }}</p>
      </div>
      <div class="card p-4 text-center">
        <p class="text-xs text-gray-400 mb-1">Avg Sell</p>
        <p class="text-xl font-bold text-danger-text">{{ currentRates.average?.avg_sell?.toFixed(4) ?? '—' }}</p>
      </div>
      <div class="card p-4 text-center">
        <p class="text-xs text-gray-400 mb-1">NBU</p>
        <p class="text-xl font-bold text-gray-900">{{ ratesStore.getNbuRate(currency)?.toFixed(4) ?? '—' }}</p>
      </div>
      <div class="card p-4 text-center">
        <p class="text-xs text-gray-400 mb-1">Banks</p>
        <p class="text-xl font-bold text-gray-900">{{ currentRates.average?.bank_count ?? 0 }}</p>
      </div>
    </div>

    <!-- Date range -->
    <div class="card p-4 flex items-center gap-2 flex-wrap">
      <span class="text-sm text-gray-500 font-medium">Period:</span>
      <button
        v-for="p in ['7d', '30d', '90d'] as const"
        :key="p"
        :class="['btn text-xs px-3 py-1.5', preset === p ? 'bg-primary-600 text-white' : 'btn-secondary']"
        @click="setPreset(p)"
      >
        {{ p === '7d' ? '7 days' : p === '30d' ? '30 days' : '90 days' }}
      </button>
    </div>

    <!-- Statistics chart -->
    <div class="card overflow-hidden">
      <div class="px-5 py-4 border-b border-surface-border flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">Rate History</h3>
        <div v-if="stats?.summary" class="flex gap-4 text-sm">
          <span class="text-gray-500">
            Buy trend:
            <RateBadge :change="stats.summary.buy_change_pct" />
          </span>
          <span class="text-gray-500">
            Sell trend:
            <RateBadge :change="stats.summary.sell_change_pct" />
          </span>
        </div>
      </div>

      <div class="p-5">
        <div v-if="loading" class="space-y-3">
          <div class="skeleton h-64 w-full rounded-xl" />
        </div>
        <ErrorState v-else-if="error" :message="error" @retry="loadStats" />
        <div v-else-if="!stats?.data?.length" class="h-64 flex items-center justify-center text-sm text-gray-400">
          No historical data for this period.
        </div>
        <CurrencyChart v-else :data="stats.data" />
      </div>
    </div>

    <!-- Bank rates table -->
    <div class="card overflow-hidden">
      <div class="px-5 py-4 border-b border-surface-border">
        <h3 class="font-semibold text-gray-900">Rates by Bank</h3>
      </div>
      <div class="overflow-x-auto">
        <table v-if="currentRates?.rates?.length" class="w-full text-sm">
          <thead>
            <tr class="border-b border-surface-border bg-surface-muted">
              <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Bank</th>
              <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Buy</th>
              <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Sell</th>
              <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Spread</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-surface-border">
            <tr
              v-for="rate in [...(currentRates?.rates ?? [])].sort((a, b) => a.sell_rate - b.sell_rate)"
              :key="rate.bank_id"
              class="hover:bg-surface-muted transition-colors"
            >
              <td class="px-5 py-3.5 font-medium text-gray-900">{{ rate.bank_name }}</td>
              <td class="px-5 py-3.5 text-right text-success-text font-semibold">{{ rate.buy_rate.toFixed(4) }}</td>
              <td class="px-5 py-3.5 text-right text-danger-text font-semibold">{{ rate.sell_rate.toFixed(4) }}</td>
              <td class="px-5 py-3.5 text-right text-gray-400 text-xs">{{ (rate.sell_rate - rate.buy_rate).toFixed(4) }}</td>
            </tr>
          </tbody>
        </table>
        <div v-else class="p-8 text-center text-sm text-gray-400">No rate data available.</div>
      </div>
    </div>
  </div>
</template>
