<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useSubscriptionsStore } from '@/stores/subscriptions'
import { useBanksStore } from '@/stores/banks'
import { useToastStore } from '@/stores/toast'
import EmptyState from '@/components/ui/EmptyState.vue'
import type { CurrencyCode, Subscription } from '@/types'

const subscriptionsStore = useSubscriptionsStore()
const banksStore         = useBanksStore()
const toast              = useToastStore()

const showForm       = ref(false)
const bankId         = ref<number | ''>('')
const currencyCode   = ref<CurrencyCode | ''>('')
const emailNotifs    = ref(true)
const threshold      = ref(5.0)
const submitting     = ref(false)

const currencies: CurrencyCode[] = ['USD', 'EUR', 'GBP', 'CHF', 'PLN']

onMounted(async () => {
  await Promise.allSettled([
    subscriptionsStore.fetch(),
    banksStore.fetchBanks({ per_page: 100 }),
  ])
})

async function submit() {
  if (!bankId.value && !currencyCode.value) {
    toast.warning('Select bank or currency', 'At least one must be selected.')
    return
  }

  submitting.value = true

  try {
    await subscriptionsStore.create({
      bank_id:              bankId.value || undefined,
      currency_code:        currencyCode.value || undefined,
      email_notifications:  emailNotifs.value,
      threshold:            threshold.value,
    })
    toast.success('Subscription added')
    showForm.value = false
    bankId.value   = ''
    currencyCode.value = ''
  } catch {
    toast.error('Failed to create subscription')
  } finally {
    submitting.value = false
  }
}

async function remove(subscription: Subscription) {
  try {
    await subscriptionsStore.remove(subscription.id)
    toast.success('Subscription removed')
  } catch {
    toast.error('Failed to remove subscription')
  }
}

async function toggleNotifications(subscription: Subscription) {
  try {
    await subscriptionsStore.update(subscription.id, {
      email_notifications: !subscription.email_notifications,
    })
  } catch {
    toast.error('Failed to update subscription')
  }
}
</script>

<template>
  <div class="space-y-6 max-w-2xl">
    <div class="page-header flex items-start justify-between">
      <div>
        <h2 class="page-title">Subscriptions</h2>
        <p class="page-subtitle">Get notified when exchange rates change significantly</p>
      </div>
      <button class="btn-primary" @click="showForm = !showForm">
        {{ showForm ? 'Cancel' : '+ Add Subscription' }}
      </button>
    </div>

    <!-- Add form -->
    <Transition name="slide-down">
      <form v-if="showForm" class="card p-5 space-y-4" @submit.prevent="submit">
        <h3 class="font-semibold text-gray-900">New Subscription</h3>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="label">Bank (optional)</label>
            <select v-model="bankId" class="input">
              <option value="">Any bank</option>
              <option v-for="bank in banksStore.banks?.data ?? []" :key="bank.id" :value="bank.id">
                {{ bank.name }}
              </option>
            </select>
          </div>
          <div>
            <label class="label">Currency (optional)</label>
            <select v-model="currencyCode" class="input">
              <option value="">Any currency</option>
              <option v-for="c in currencies" :key="c" :value="c">{{ c }}</option>
            </select>
          </div>
        </div>

        <div>
          <label class="label">Alert Threshold (%)</label>
          <input v-model="threshold" type="number" min="0.1" max="100" step="0.1" class="input">
          <p class="mt-1 text-xs text-gray-400">Get notified when rate changes by this percentage or more.</p>
        </div>

        <div class="flex items-center gap-3">
          <input id="email-notifs" v-model="emailNotifs" type="checkbox" class="rounded border-gray-300 text-primary-600">
          <label for="email-notifs" class="text-sm text-gray-700">Send email notifications</label>
        </div>

        <button type="submit" class="btn-primary" :disabled="submitting">
          {{ submitting ? 'Adding...' : 'Add Subscription' }}
        </button>
      </form>
    </Transition>

    <!-- List -->
    <div v-if="subscriptionsStore.loading" class="space-y-3">
      <div v-for="i in 3" :key="i" class="skeleton h-20 rounded-2xl" />
    </div>

    <EmptyState
      v-else-if="subscriptionsStore.items.length === 0"
      title="No subscriptions yet"
      description="Add a subscription to get notified about significant rate changes."
      icon="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
    />

    <div v-else class="space-y-3">
      <div
        v-for="sub in subscriptionsStore.items"
        :key="sub.id"
        class="card p-4 flex items-center gap-4 flex-wrap"
      >
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 flex-wrap">
            <span v-if="sub.bank?.name" class="font-semibold text-gray-900">{{ sub.bank.name }}</span>
            <span v-if="sub.currency_code" class="badge bg-primary-50 text-primary-700">{{ sub.currency_code }}</span>
            <span v-if="!sub.bank_id && !sub.currency_code" class="text-sm text-gray-400">All banks & currencies</span>
          </div>
          <p class="text-xs text-gray-400 mt-1">
            Alert at ≥{{ sub.threshold }}% change
            · {{ sub.email_notifications ? 'Email on' : 'Email off' }}
          </p>
        </div>
        <div class="flex items-center gap-2">
          <button
            :class="['w-10 h-6 rounded-full relative transition-colors', sub.email_notifications ? 'bg-primary-600' : 'bg-gray-200']"
            @click="toggleNotifications(sub)"
          >
            <span :class="['absolute top-0.5 left-0.5 w-5 h-5 rounded-full bg-white shadow transition-transform', sub.email_notifications ? 'translate-x-4' : '']" />
          </button>
          <button class="btn-ghost text-danger p-2" @click="remove(sub)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.2s ease;
}
.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}
</style>
