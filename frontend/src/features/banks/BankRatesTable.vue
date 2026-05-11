<script setup lang="ts">
import type { ExchangeRate } from '@/types'

defineProps<{ rates: ExchangeRate[] }>()
</script>

<template>
  <div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-surface-border">
      <h3 class="font-semibold text-gray-900">Current Exchange Rates</h3>
    </div>
    <div v-if="rates.length === 0" class="p-8 text-center text-sm text-gray-500">
      No rates available.
    </div>
    <table v-else class="w-full text-sm">
      <thead>
        <tr class="border-b border-surface-border bg-surface-muted">
          <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Currency</th>
          <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Buy (UAH)</th>
          <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Sell (UAH)</th>
          <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Spread</th>
          <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Updated</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-surface-border">
        <tr v-for="rate in rates" :key="rate.currency_code" class="hover:bg-surface-muted transition-colors">
          <td class="px-5 py-3.5">
            <div class="flex items-center gap-2">
              <span class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center text-primary-700 text-xs font-bold">
                {{ rate.currency_code }}
              </span>
              <span class="font-medium text-gray-900">{{ rate.currency_code }}</span>
            </div>
          </td>
          <td class="px-5 py-3.5 text-right font-semibold text-success-text">{{ rate.buy_rate.toFixed(4) }}</td>
          <td class="px-5 py-3.5 text-right font-semibold text-danger-text">{{ rate.sell_rate.toFixed(4) }}</td>
          <td class="px-5 py-3.5 text-right text-gray-500">{{ (rate.sell_rate - rate.buy_rate).toFixed(4) }}</td>
          <td class="px-5 py-3.5 text-right text-gray-400 text-xs">
            {{ new Date(rate.fetched_at).toLocaleTimeString('uk-UA', { hour: '2-digit', minute: '2-digit' }) }}
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
