import { defineStore } from 'pinia'
import { ref } from 'vue'
import { banksApi, type BankFilters } from '@/api/banks'
import type { Bank, BankDetail, PaginatedResponse } from '@/types'

export const useBanksStore = defineStore('banks', () => {
  const banks    = ref<PaginatedResponse<Bank> | null>(null)
  const current  = ref<BankDetail | null>(null)
  const loading  = ref(false)
  const error    = ref<string | null>(null)

  async function fetchBanks(filters: BankFilters = {}): Promise<void> {
    loading.value = true
    error.value   = null

    try {
      banks.value = await banksApi.list(filters)
    } catch (e) {
      error.value = 'Failed to load banks.'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function fetchBank(slug: string): Promise<void> {
    loading.value = true
    error.value   = null
    current.value = null

    try {
      const res     = await banksApi.show(slug)
      current.value = res.data
    } catch (e) {
      error.value = 'Bank not found.'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { banks, current, loading, error, fetchBanks, fetchBank }
})
