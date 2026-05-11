<script setup lang="ts">
import { computed } from 'vue'
import VChart from 'vue-echarts'
import { use } from 'echarts/core'
import { CanvasRenderer } from 'echarts/renderers'
import { LineChart } from 'echarts/charts'
import {
  TitleComponent,
  TooltipComponent,
  GridComponent,
  LegendComponent,
  DataZoomComponent,
} from 'echarts/components'
import type { HistoryPoint } from '@/types'
import type { EChartsOption } from 'echarts'

use([CanvasRenderer, LineChart, TitleComponent, TooltipComponent, GridComponent, LegendComponent, DataZoomComponent])

const props = defineProps<{ data: HistoryPoint[] }>()

const option = computed((): EChartsOption => ({
  tooltip: {
    trigger: 'axis',
    axisPointer: { type: 'cross' },
    formatter: (params: unknown) => {
      const ps = params as Array<{ name: string; marker: string; seriesName: string; value: number }>
      const date = ps[0]?.name ?? ''
      const rows = ps.map((p) => `<div style="display:flex;justify-content:space-between;gap:16px;"><span>${p.marker}${p.seriesName}</span><strong>${p.value?.toFixed(4)}</strong></div>`).join('')
      return `<div style="font-size:12px;"><div style="margin-bottom:4px;color:#6b7280;">${date}</div>${rows}</div>`
    },
  },
  legend: {
    data: ['Avg Buy', 'Avg Sell', 'NBU Rate'],
    bottom: 0,
    textStyle: { color: '#6b7280', fontSize: 12 },
  },
  grid: { top: 12, left: 8, right: 8, bottom: 48, containLabel: true },
  xAxis: {
    type: 'category',
    data: props.data.map((d) => d.date),
    axisLine: { lineStyle: { color: '#e2e8f0' } },
    axisTick: { show: false },
    axisLabel: { color: '#9ca3af', fontSize: 11 },
  },
  yAxis: {
    type: 'value',
    scale: true,
    axisLine: { show: false },
    splitLine: { lineStyle: { color: '#f1f5f9' } },
    axisLabel: { color: '#9ca3af', fontSize: 11, formatter: (v: number) => v.toFixed(2) },
  },
  dataZoom: [
    { type: 'inside', start: 0, end: 100 },
  ],
  series: [
    {
      name: 'Avg Buy',
      type: 'line',
      data: props.data.map((d) => d.avg_buy),
      smooth: true,
      symbol: 'none',
      lineStyle: { color: '#22c55e', width: 2 },
      areaStyle: { color: { type: 'linear', x: 0, y: 0, x2: 0, y2: 1, colorStops: [{ offset: 0, color: 'rgba(34,197,94,.12)' }, { offset: 1, color: 'rgba(34,197,94,0)' }] } },
    },
    {
      name: 'Avg Sell',
      type: 'line',
      data: props.data.map((d) => d.avg_sell),
      smooth: true,
      symbol: 'none',
      lineStyle: { color: '#ef4444', width: 2 },
      areaStyle: { color: { type: 'linear', x: 0, y: 0, x2: 0, y2: 1, colorStops: [{ offset: 0, color: 'rgba(239,68,68,.10)' }, { offset: 1, color: 'rgba(239,68,68,0)' }] } },
    },
    {
      name: 'NBU Rate',
      type: 'line',
      data: props.data.map((d) => d.nbu_rate),
      smooth: true,
      symbol: 'none',
      lineStyle: { color: '#6366f1', width: 1.5, type: 'dashed' },
    },
  ],
}))
</script>

<template>
  <VChart class="h-64 w-full" :option="option" autoresize />
</template>
