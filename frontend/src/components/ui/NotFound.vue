<script setup lang="ts">
import { RouterLink } from 'vue-router'
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-surface-muted">
    <div class="text-center px-4">
      <p class="text-8xl font-bold text-primary-200">404</p>
      <h1 class="mt-4 text-3xl font-bold text-gray-900">Page not found</h1>
      <p class="mt-2 text-gray-500">The page you're looking for doesn't exist.</p>
      <RouterLink to="/" class="btn-primary mt-8 inline-flex">Go to Dashboard</RouterLink>
    </div>
  </div>
</template>
