<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref } from 'vue'
import type { Map as LeafletMap } from 'leaflet'
import type { Branch } from '@/types'

const props = defineProps<{
  branches: Branch[]
  bankName: string
}>()

const mapEl  = ref<HTMLDivElement | null>(null)
let mapInstance: LeafletMap | null = null

onMounted(async () => {
  if (!props.branches.length || !mapEl.value) return

  const L = (await import('leaflet')).default
  await import('leaflet/dist/leaflet.css')

  const first = props.branches[0]

  mapInstance = L.map(mapEl.value, { zoomControl: true }).setView(
    [first.latitude, first.longitude],
    13,
  )

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
  }).addTo(mapInstance)

  const icon = L.divIcon({
    className: '',
    html: `<div style="
      width:32px;height:32px;border-radius:50% 50% 50% 0;
      background:#2563eb;border:2px solid white;
      box-shadow:0 2px 6px rgba(0,0,0,.3);
      transform:rotate(-45deg);
    "></div>`,
    iconSize:   [32, 32],
    iconAnchor: [16, 32],
  })

  props.branches.forEach((branch) => {
    L.marker([branch.latitude, branch.longitude], { icon })
      .addTo(mapInstance!)
      .bindPopup(`
        <strong>${branch.name}</strong><br/>
        ${branch.address}${branch.phone ? `<br/>${branch.phone}` : ''}
      `)
  })
})

onBeforeUnmount(() => {
  mapInstance?.remove()
  mapInstance = null
})
</script>

<template>
  <div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-surface-border flex items-center justify-between">
      <h3 class="font-semibold text-gray-900">Branches ({{ branches.length }})</h3>
    </div>
    <div v-if="branches.length === 0" class="p-8 text-center text-sm text-gray-500">
      No branches available.
    </div>
    <div v-else ref="mapEl" class="h-80 w-full" />
  </div>
</template>
