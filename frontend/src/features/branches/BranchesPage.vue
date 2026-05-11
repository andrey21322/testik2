<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount, watch } from 'vue'
import type { Map as LeafletMap, Marker } from 'leaflet'
import { branchesApi } from '@/api/branches'
import { useGeolocation } from '@/composables/useGeolocation'
import EmptyState from '@/components/ui/EmptyState.vue'
import type { Branch } from '@/types'

const { status, coordinates, request } = useGeolocation()

const branches  = ref<Branch[]>([])
const loading   = ref(false)
const apiError  = ref<string | null>(null)
const radius    = ref(15)

const mapEl = ref<HTMLDivElement | null>(null)
let mapInstance: LeafletMap | null = null

async function loadNearby() {
  if (!coordinates.value) return

  loading.value  = true
  apiError.value = null

  try {
    const res  = await branchesApi.nearby({
      lat:    coordinates.value.lat,
      lng:    coordinates.value.lng,
      radius: radius.value,
    })
    branches.value = res.data
    await renderMarkers()
  } catch {
    apiError.value = 'Failed to load nearby branches.'
  } finally {
    loading.value = false
  }
}

watch(coordinates, () => {
  if (coordinates.value) void loadNearby()
})

watch(radius, () => {
  if (coordinates.value) void loadNearby()
})

async function initMap() {
  if (!mapEl.value) return

  const L = (await import('leaflet')).default
  await import('leaflet/dist/leaflet.css')

  mapInstance = L.map(mapEl.value).setView([50.4501, 30.5234], 12)

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
  }).addTo(mapInstance)
}

let markers: Marker[] = []

async function renderMarkers() {
  if (!mapInstance || !coordinates.value) return

  const L = (await import('leaflet')).default

  markers.forEach((m) => m.remove())
  markers = []

  // User position
  L.circle([coordinates.value.lat, coordinates.value.lng], {
    radius:      radius.value * 1000,
    color:       '#2563eb',
    fillColor:   '#2563eb',
    fillOpacity: 0.05,
    weight:      1,
  }).addTo(mapInstance)

  mapInstance.setView([coordinates.value.lat, coordinates.value.lng], 13)

  const branchIcon = L.divIcon({
    className: '',
    html: `<div style="width:24px;height:24px;border-radius:50% 50% 50% 0;background:#2563eb;border:2px solid white;box-shadow:0 2px 6px rgba(0,0,0,.3);transform:rotate(-45deg);"></div>`,
    iconSize:   [24, 24],
    iconAnchor: [12, 24],
  })

  branches.value.forEach((branch) => {
    const m = L.marker([branch.latitude, branch.longitude], { icon: branchIcon })
      .addTo(mapInstance!)
      .bindPopup(`
        <strong>${branch.bank_name ?? 'Branch'}</strong><br/>
        <span style="font-size:12px;">${branch.name}</span><br/>
        <span style="font-size:11px;color:#6b7280;">${branch.address}</span>
        ${branch.distance_km != null ? `<br/><span style="font-size:11px;color:#2563eb;">📍 ${branch.distance_km.toFixed(1)} km away</span>` : ''}
      `)
    markers.push(m)
  })
}

onMounted(async () => {
  await initMap()
  request()
})

onBeforeUnmount(() => {
  mapInstance?.remove()
  mapInstance = null
})
</script>

<template>
  <div class="space-y-6">
    <div class="page-header">
      <h2 class="page-title">Branch Map</h2>
      <p class="page-subtitle">Find bank branches near your location</p>
    </div>

    <!-- Controls -->
    <div class="card p-4 flex flex-wrap items-center gap-4">
      <div class="flex items-center gap-2">
        <span class="text-sm text-gray-500">Search radius:</span>
        <select v-model="radius" class="input w-28 text-sm">
          <option :value="5">5 km</option>
          <option :value="10">10 km</option>
          <option :value="15">15 km</option>
          <option :value="25">25 km</option>
          <option :value="50">50 km</option>
        </select>
      </div>

      <button
        :disabled="status === 'loading'"
        class="btn-primary"
        @click="request"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        {{ status === 'loading' ? 'Detecting...' : 'Use my location' }}
      </button>

      <!-- Status messages -->
      <span v-if="status === 'denied'" class="text-sm text-danger">
        Location access denied. Please enable it in browser settings.
      </span>
      <span v-if="status === 'granted' && branches.length > 0" class="text-sm text-gray-500">
        Found {{ branches.length }} branch{{ branches.length !== 1 ? 'es' : '' }} within {{ radius }} km
      </span>
    </div>

    <!-- Map -->
    <div class="card overflow-hidden">
      <div ref="mapEl" class="h-[500px] w-full" />
    </div>

    <!-- Branches list -->
    <div v-if="branches.length > 0" class="card overflow-hidden">
      <div class="px-5 py-4 border-b border-surface-border">
        <h3 class="font-semibold text-gray-900">Nearest Branches</h3>
      </div>
      <div class="divide-y divide-surface-border">
        <div
          v-for="branch in branches"
          :key="branch.id"
          class="px-5 py-4 hover:bg-surface-muted transition-colors"
        >
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="font-medium text-gray-900">{{ branch.bank_name }}</p>
              <p class="text-sm text-gray-500">{{ branch.name }}</p>
              <p class="text-sm text-gray-400">{{ branch.address }}, {{ branch.city }}</p>
              <p v-if="branch.phone" class="text-sm text-gray-400">{{ branch.phone }}</p>
            </div>
            <div v-if="branch.distance_km != null" class="shrink-0 text-right">
              <span class="badge bg-primary-50 text-primary-700 font-semibold">
                {{ branch.distance_km.toFixed(1) }} km
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty state when location granted but no branches -->
    <EmptyState
      v-if="status === 'granted' && !loading && branches.length === 0"
      title="No branches nearby"
      :description="`No branches found within ${radius} km of your location.`"
    />
  </div>
</template>
