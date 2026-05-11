<script setup lang="ts">
defineProps<{ lines?: number }>()
</script>

<template>
  <div class="card p-5 space-y-3">
    <div class="flex items-center gap-3">
      <div class="skeleton w-10 h-10 rounded-xl" />
      <div class="flex-1 space-y-2">
        <div class="skeleton h-4 w-2/3 rounded" />
        <div class="skeleton h-3 w-1/3 rounded" />
      </div>
    </div>
    <div v-for="i in (lines ?? 3)" :key="i" :class="['skeleton h-3 rounded', i === (lines ?? 3) ? 'w-3/4' : 'w-full']" />
  </div>
</template>
