import httpClient from './client'
import type { Bank, BankDetail, PaginatedResponse } from '@/types'

export interface BankFilters {
  search?: string
  min_rating?: number
  sort?: 'name' | 'rating' | 'created_at'
  order?: 'asc' | 'desc'
  per_page?: number
  page?: number
}

export const banksApi = {
  list(filters: BankFilters = {}): Promise<PaginatedResponse<Bank>> {
    return httpClient.get('/banks', { params: filters }).then((r) => r.data)
  },

  show(slug: string): Promise<{ data: BankDetail }> {
    return httpClient.get(`/banks/${slug}`).then((r) => r.data)
  },

  branches(slug: string) {
    return httpClient.get(`/banks/${slug}/branches`).then((r) => r.data)
  },

  rates(slug: string) {
    return httpClient.get(`/banks/${slug}/rates`).then((r) => r.data)
  },
}
