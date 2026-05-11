<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'
import { useBanksStore } from '@/stores/banks'
import { useDebounce } from '@/composables/useDebounce'
import BankCard from './BankCard.vue'
import SkeletonCard from '@/components/ui/SkeletonCard.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorState from '@/components/ui/ErrorState.vue'

const banksStore = useBanksStore()

const search    = ref('')
const minRating = ref<number | ''>('')
const sort      = ref<'rating' | 'name'>('rating')
const page      = ref(1)

const debouncedSearch = useDebounce(search, 400)

async function load() {
  await banksStore.fetchBanks({
    search:     debouncedSearch.value || undefined,
    min_rating: minRating.value !== '' ? Number(minRating.value) : undefined,
    sort:       sort.value,
    order:      'desc',
    per_page:   12,
    page:       page.value,
  })
}

watch([debouncedSearch, minRating, sort], () => {
  page.value = 1
  void load()
})

watch(page, () => load())

onMounted(() => load())
</script>

<template>
  <div class="space-y-6">
    <div class="page-header">
      <h2 class="page-title">Banks</h2>
      <p class="page-subtitle">Compare Ukrainian banks and their exchange rates</p>
    </div>

    <!-- Filters -->
    <div class="card p-4 flex flex-wrap gap-3">
      <div class="flex-1 min-w-48">
        <input
          v-model="search"
          class="input"
          placeholder="Search banks..."
          type="search"
        >
      </div>

      <select v-model="minRating" class="input w-36">
        <option value="">Any rating</option>
        <option :value="3">3+ stars</option>
        <option :value="4">4+ stars</option>
        <option :value="4.5">4.5+ stars</option>
      </select>

      <select v-model="sort" class="input w-36">
        <option value="rating">By rating</option>
        <option value="name">By name</option>
      </select>
    </div>

    <!-- Results -->
    <ErrorState
      v-if="banksStore.error"
      :message="banksStore.error"
      @retry="load"
    />

    <template v-else>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <template v-if="banksStore.loading">
          <SkeletonCard v-for="i in 6" :key="i" />
        </template>
        <template v-else>
          <BankCard
            v-for="bank in banksStore.banks?.data ?? []"
            :key="bank.id"
            :bank="bank"
          />
        </template>
      </div>

      <EmptyState
        v-if="!banksStore.loading && !(banksStore.banks?.data?.length)"
        title="No banks found"
        description="Try adjusting your search or filter criteria."
      />

      <!-- Pagination -->
      <div
        v-if="banksStore.banks && banksStore.banks.meta.last_page > 1"
        class="flex items-center justify-center gap-2"
      >
        <button
          class="btn-secondary"
          :disabled="page === 1"
          @click="page--"
        >
          Previous
        </button>
        <span class="text-sm text-gray-500">
          Page {{ page }} of {{ banksStore.banks.meta.last_page }}
        </span>
        <button
          class="btn-secondary"
          :disabled="page >= banksStore.banks.meta.last_page"
          @click="page++"
        >
          Next
        </button>
      </div>
    </template>
  </div>
</template>
