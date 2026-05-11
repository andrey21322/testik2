import { ref, computed } from 'vue'

export type DateRangePreset = '7d' | '30d' | '90d' | 'custom'

export function useDateRange(defaultPreset: DateRangePreset = '30d') {
  const preset = ref<DateRangePreset>(defaultPreset)

  const from = computed(() => {
    const now = new Date()

    switch (preset.value) {
      case '7d':  return formatDate(subDays(now, 7))
      case '30d': return formatDate(subDays(now, 30))
      case '90d': return formatDate(subDays(now, 90))
      default:    return customFrom.value
    }
  })

  const to = computed(() => {
    if (preset.value === 'custom') return customTo.value
    return formatDate(new Date())
  })

  const customFrom = ref(formatDate(subDays(new Date(), 30)))
  const customTo   = ref(formatDate(new Date()))

  function setPreset(p: DateRangePreset): void {
    preset.value = p
  }

  function setCustomRange(f: string, t: string): void {
    preset.value = 'custom'
    customFrom.value = f
    customTo.value   = t
  }

  return { preset, from, to, customFrom, customTo, setPreset, setCustomRange }
}

function subDays(date: Date, days: number): Date {
  const d = new Date(date)
  d.setDate(d.getDate() - days)
  return d
}

function formatDate(date: Date): string {
  return date.toISOString().split('T')[0]
}
