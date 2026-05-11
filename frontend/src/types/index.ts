// ─── Domain Types ─────────────────────────────────────────────────────────────

export type CurrencyCode = 'USD' | 'EUR' | 'GBP' | 'CHF' | 'PLN'

export interface Bank {
  id: number
  name: string
  slug: string
  description: string | null
  logo_url: string | null
  website: string | null
  rating: number | null
  email: string | null
  phone: string | null
  legal_address: string | null
  created_at: string
}

export interface BankDetail extends Bank {
  rates: ExchangeRate[]
  branches_count: number
  branches: Branch[]
}

export interface ExchangeRate {
  bank_id: number
  bank_name?: string
  bank_slug?: string
  currency_code: CurrencyCode
  buy_rate: number
  sell_rate: number
  fetched_at: string
}

export interface CurrencyRates {
  currency: CurrencyCode
  label: string
  symbol: string
  average: CurrencyAverage
  rates: ExchangeRate[]
}

export interface CurrencyAverage {
  currency: CurrencyCode
  avg_buy: number
  avg_sell: number
  min_buy: number
  max_buy: number
  min_sell: number
  max_sell: number
  bank_count: number
}

export interface NbuRate {
  currency_code: CurrencyCode
  rate: number
  date: string
  name: string
}

export interface Branch {
  id: number
  bank_id: number
  bank_name?: string
  bank_slug?: string
  name: string
  address: string
  city: string | null
  latitude: number
  longitude: number
  phone: string | null
  working_hours: WorkingHour[] | null
  distance_km?: number
}

export interface WorkingHour {
  day: string
  open: string
  close: string
}

export interface User {
  id: number
  name: string
  email: string
  notifications_enabled: boolean
  created_at: string
}

export interface Subscription {
  id: number
  user_id: number
  bank_id: number | null
  currency_code: CurrencyCode | null
  email_notifications: boolean
  threshold: number
  bank?: Bank
  created_at: string
}

export interface Notification {
  id: number
  user_id: number
  type: string
  title: string
  body: string
  data: Record<string, unknown> | null
  read_at: string | null
  sent_at: string | null
  created_at: string
}

// ─── Historical / Statistics ────────────────────────────────────────────────

export interface HistoryPoint {
  date: string
  avg_buy: number
  avg_sell: number
  nbu_rate: number
  min_buy: number
  max_buy: number
  volatility: number
}

export interface StatisticsSummary {
  buy_change_pct: number
  sell_change_pct: number
  avg_buy: number
  avg_sell: number
  avg_volatility: number
}

export interface CurrencyStatistics {
  currency: CurrencyCode
  from: string
  to: string
  data: HistoryPoint[]
  summary: StatisticsSummary | null
}

// ─── API Pagination ───────────────────────────────────────────────────────────

export interface PaginationMeta {
  current_page: number
  last_page: number
  per_page: number
  total: number
}

export interface PaginatedResponse<T> {
  data: T[]
  meta: PaginationMeta
}

// ─── Auth ────────────────────────────────────────────────────────────────────

export interface AuthResponse {
  user: User
  token: string
}

// ─── Geolocation ─────────────────────────────────────────────────────────────

export interface Coordinates {
  lat: number
  lng: number
}

export type GeolocationStatus =
  | 'idle'
  | 'loading'
  | 'granted'
  | 'denied'
  | 'unavailable'
  | 'error'

// ─── UI ──────────────────────────────────────────────────────────────────────

export type ToastType = 'success' | 'error' | 'warning' | 'info'

export interface Toast {
  id: string
  type: ToastType
  title: string
  message?: string
  duration?: number
}

export type LoadingState = 'idle' | 'loading' | 'success' | 'error'
