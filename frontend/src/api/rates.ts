import httpClient from './client'
import type {
  CurrencyCode,
  CurrencyRates,
  CurrencyAverage,
  CurrencyStatistics,
  NbuRate,
} from '@/types'

export const ratesApi = {
  all(currencies?: CurrencyCode[]): Promise<{ data: CurrencyRates[] }> {
    const params = currencies ? { currencies: currencies.join(',') } : {}
    return httpClient.get('/rates', { params }).then((r) => r.data)
  },

  forCurrency(currency: CurrencyCode): Promise<{ currency: CurrencyCode; data: CurrencyRates['rates'] }> {
    return httpClient.get(`/rates/${currency}`).then((r) => r.data)
  },

  average(currency: CurrencyCode): Promise<{ data: CurrencyAverage }> {
    return httpClient.get(`/rates/${currency}/average`).then((r) => r.data)
  },

  nbu(): Promise<{ data: NbuRate[] }> {
    return httpClient.get('/rates/nbu').then((r) => r.data)
  },

  statistics(
    currency: CurrencyCode,
    from: string,
    to: string,
  ): Promise<{ data: CurrencyStatistics }> {
    return httpClient.get(`/rates/${currency}/statistics`, { params: { from, to } }).then((r) => r.data)
  },
}
