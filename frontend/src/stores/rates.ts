import { defineStore } from 'pinia'
import { ref } from 'vue'
import { ratesApi } from '@/api/rates'
import type { CurrencyCode, CurrencyRates, CurrencyStatistics, NbuRate } from '@/types'

export const useRatesStore = defineStore('rates', () => {
  const allRates   = ref<CurrencyRates[]>([])
  const nbuRates   = ref<NbuRate[]>([])
  const statistics = ref<Record<string, CurrencyStatistics>>({})
  const loading    = ref(false)
  const error      = ref<string | null>(null)

  async function fetchAllRates(currencies?: CurrencyCode[]): Promise<void> {
    loading.value = true
    error.value   = null

    try {
      const res    = await ratesApi.all(currencies)
      allRates.value = res.data
    } catch (e) {
      error.value = 'Failed to load exchange rates.'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function fetchNbuRates(): Promise<void> {
    try {
      const res    = await ratesApi.nbu()
      nbuRates.value = res.data
    } catch {
      nbuRates.value = []
    }
  }

  async function fetchStatistics(currency: CurrencyCode, from: string, to: string): Promise<CurrencyStatistics> {
    const key = `${currency}:${from}:${to}`

    if (statistics.value[key]) {
      return statistics.value[key]
    }

    const res = await ratesApi.statistics(currency, from, to)
    statistics.value[key] = res.data

    return res.data
  }

  function getRatesForCurrency(currency: CurrencyCode): CurrencyRates | undefined {
    return allRates.value.find((r) => r.currency === currency)
  }

  function getNbuRate(currency: CurrencyCode): number | null {
    return nbuRates.value.find((r) => r.currency_code === currency)?.rate ?? null
  }

  return {
    allRates,
    nbuRates,
    statistics,
    loading,
    error,
    fetchAllRates,
    fetchNbuRates,
    fetchStatistics,
    getRatesForCurrency,
    getNbuRate,
  }
})
