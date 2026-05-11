<script setup lang="ts">
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import type { CurrencyCode, CurrencyRates } from '@/types'

const props = defineProps<{
  currencyCode: CurrencyCode
  rates?: CurrencyRates
  nbuRate: number | null
}>()

const symbols: Record<CurrencyCode, string> = {
  USD: '$', EUR: '€', GBP: '£', CHF: 'Fr', PLN: 'zł',
}

const labels: Record<CurrencyCode, string> = {
  USD: 'US Dollar', EUR: 'Euro', GBP: 'British Pound', CHF: 'Swiss Franc', PLN: 'Polish Zloty',
}

const avgBuy  = computed(() => props.rates?.average?.avg_buy ?? null)
const avgSell = computed(() => props.rates?.average?.avg_sell ?? null)
</script>

<template>
  <RouterLink :to="`/currencies/${currencyCode}`" class="card-hover p-5 block group">
    <div class="flex items-center justify-between mb-3">
      <div>
        <div class="text-lg font-bold text-gray-900">{{ symbols[currencyCode] }} {{ currencyCode }}</div>
        <div class="text-xs text-gray-400">{{ labels[currencyCode] }}</div>
      </div>
      <div class="w-9 h-9 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 font-bold text-xs group-hover:bg-primary-100 transition-colors">
        {{ currencyCode.slice(0, 2) }}
      </div>
    </div>

    <div v-if="avgBuy !== null && avgSell !== null" class="space-y-1.5">
      <div class="flex justify-between text-sm">
        <span class="text-gray-500">Buy</span>
        <span class="font-semibold text-gray-900">{{ avgBuy.toFixed(2) }}</span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-gray-500">Sell</span>
        <span class="font-semibold text-gray-900">{{ avgSell.toFixed(2) }}</span>
      </div>
      <div v-if="nbuRate" class="flex justify-between text-xs border-t border-surface-border pt-1.5 mt-1.5">
        <span class="text-gray-400">NBU</span>
        <span class="text-gray-500">{{ nbuRate.toFixed(2) }}</span>
      </div>
    </div>

    <div v-else class="space-y-1.5">
      <div class="skeleton h-4 w-full rounded" />
      <div class="skeleton h-4 w-3/4 rounded" />
    </div>
  </RouterLink>
</template>
