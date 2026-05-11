import httpClient from './client'
import type { Branch } from '@/types'

export interface NearbyParams {
  lat: number
  lng: number
  radius?: number
  bank_id?: number
}

export const branchesApi = {
  nearby(params: NearbyParams): Promise<{ data: Branch[] }> {
    return httpClient.get('/branches/nearby', { params }).then((r) => r.data)
  },
}
