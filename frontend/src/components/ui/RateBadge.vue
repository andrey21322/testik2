<script setup lang="ts">
const props = defineProps<{
  change: number
  suffix?: string
}>()

const isPositive = () => props.change > 0
const isZero     = () => props.change === 0
</script>

<template>
  <span
    :class="[
      'inline-flex items-center gap-0.5 font-medium text-xs',
      isZero()
        ? 'text-gray-500'
        : isPositive()
          ? 'text-danger'
          : 'text-success',
    ]"
  >
    <svg v-if="!isZero()" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        :d="isPositive() ? 'M4.5 15.75l7.5-7.5 7.5 7.5' : 'M19.5 8.25l-7.5 7.5-7.5-7.5'"
      />
    </svg>
    {{ isPositive() ? '+' : '' }}{{ change.toFixed(2) }}{{ suffix ?? '%' }}
  </span>
</template>
