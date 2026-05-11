import { ref } from 'vue'
import type { Coordinates, GeolocationStatus } from '@/types'

export function useGeolocation() {
  const status      = ref<GeolocationStatus>('idle')
  const coordinates = ref<Coordinates | null>(null)
  const error       = ref<string | null>(null)

  function request(): void {
    if (!navigator.geolocation) {
      status.value = 'unavailable'
      error.value  = 'Geolocation is not supported by your browser.'
      return
    }

    status.value = 'loading'

    navigator.geolocation.getCurrentPosition(
      (position) => {
        coordinates.value = {
          lat: position.coords.latitude,
          lng: position.coords.longitude,
        }
        status.value = 'granted'
        error.value  = null
      },
      (geolocationError) => {
        // Use numeric constants — GeolocationPositionError may not exist in all environments
        switch (geolocationError.code) {
          case 1: // PERMISSION_DENIED
            status.value = 'denied'
            error.value  = 'Location access was denied. Please enable it in browser settings.'
            break
          case 2: // POSITION_UNAVAILABLE
            status.value = 'unavailable'
            error.value  = 'Location information is unavailable.'
            break
          case 3: // TIMEOUT
            status.value = 'error'
            error.value  = 'Location request timed out.'
            break
          default:
            status.value = 'error'
            error.value  = 'An unknown error occurred.'
        }
      },
      {
        timeout:            10_000,
        maximumAge:         60_000,
        enableHighAccuracy: false,
      },
    )
  }

  return { status, coordinates, error, request }
}
