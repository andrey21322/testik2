import { describe, it, expect, vi, beforeEach } from 'vitest'
import { useGeolocation } from '@/composables/useGeolocation'

describe('useGeolocation', () => {
  beforeEach(() => {
    vi.restoreAllMocks()
  })

  it('starts with idle status', () => {
    const { status, coordinates } = useGeolocation()
    expect(status.value).toBe('idle')
    expect(coordinates.value).toBeNull()
  })

  it('sets unavailable when geolocation not supported', () => {
    Object.defineProperty(global.navigator, 'geolocation', {
      value:       undefined,
      configurable: true,
    })

    const { status, error, request } = useGeolocation()
    request()
    expect(status.value).toBe('unavailable')
    expect(error.value).toContain('not supported')
  })

  it('sets granted status on success', () => {
    const mockPosition = { coords: { latitude: 50.45, longitude: 30.52, accuracy: 10 } }

    Object.defineProperty(global.navigator, 'geolocation', {
      value: {
        getCurrentPosition: (success: (pos: unknown) => void) => success(mockPosition),
      },
      configurable: true,
    })

    const { status, coordinates, request } = useGeolocation()
    request()
    expect(status.value).toBe('granted')
    expect(coordinates.value).toEqual({ lat: 50.45, lng: 30.52 })
  })

  it('sets denied status when permission denied', () => {
    Object.defineProperty(global.navigator, 'geolocation', {
      value: {
        getCurrentPosition: (_: unknown, error: (e: { code: number }) => void) =>
          error({ code: 1 }),
      },
      configurable: true,
    })

    const { status, error, request } = useGeolocation()
    request()
    expect(status.value).toBe('denied')
    expect(error.value).toContain('denied')
  })
})
