import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior: () => ({ top: 0 }),
  routes: [
    {
      path: '/',
      component: () => import('@/components/layout/AppLayout.vue'),
      children: [
        {
          path: '',
          name: 'dashboard',
          component: () => import('@/features/dashboard/DashboardPage.vue'),
          meta: { title: 'Dashboard' },
        },
        {
          path: 'banks',
          name: 'banks',
          component: () => import('@/features/banks/BanksPage.vue'),
          meta: { title: 'Banks' },
        },
        {
          path: 'banks/:slug',
          name: 'bank-detail',
          component: () => import('@/features/banks/BankDetailPage.vue'),
          props: true,
          meta: { title: 'Bank Details' },
        },
        {
          path: 'currencies',
          name: 'currencies',
          component: () => import('@/features/currencies/CurrenciesPage.vue'),
          meta: { title: 'Exchange Rates' },
        },
        {
          path: 'currencies/:code',
          name: 'currency-detail',
          component: () => import('@/features/currencies/CurrencyDetailPage.vue'),
          props: true,
          meta: { title: 'Currency Statistics' },
        },
        {
          path: 'branches',
          name: 'branches',
          component: () => import('@/features/branches/BranchesPage.vue'),
          meta: { title: 'Branch Map' },
        },
        {
          path: 'profile',
          name: 'profile',
          component: () => import('@/features/profile/ProfilePage.vue'),
          meta: { title: 'Profile', requiresAuth: true },
        },
        {
          path: 'subscriptions',
          name: 'subscriptions',
          component: () => import('@/features/subscriptions/SubscriptionsPage.vue'),
          meta: { title: 'Subscriptions', requiresAuth: true },
        },
        {
          path: 'notifications',
          name: 'notifications',
          component: () => import('@/features/notifications/NotificationsPage.vue'),
          meta: { title: 'Notifications', requiresAuth: true },
        },
      ],
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('@/features/auth/LoginPage.vue'),
      meta: { title: 'Sign In', guestOnly: true },
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('@/features/auth/RegisterPage.vue'),
      meta: { title: 'Create Account', guestOnly: true },
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'not-found',
      component: () => import('@/components/ui/NotFound.vue'),
      meta: { title: '404 Not Found' },
    },
  ],
})

router.beforeEach(async (to, _from) => {
  const authStore = useAuthStore()

  // Restore session on app init (first navigation)
  if (authStore.token && !authStore.user) {
    await authStore.fetchMe()
  }

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if (to.meta.guestOnly && authStore.isAuthenticated) {
    return { name: 'dashboard' }
  }

  document.title = `${String(to.meta.title ?? '')} — Exchange Monitor`
})

export default router
