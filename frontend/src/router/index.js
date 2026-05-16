import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('../views/LoginPage.vue'),
    meta: { guestOnly: true },
  },
  {
    path: '/',
    component: () => import('../components/layout/AppLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', redirect: { name: 'dashboard' } },
      {
        path: 'dashboard',
        name: 'dashboard',
        component: () => import('../views/DashboardPage.vue'),
      },
      {
        path: 'complaints',
        name: 'complaints',
        component: () => import('../views/ComplaintsListPage.vue'),
      },
      {
        path: 'complaints/create',
        name: 'complaints-create',
        meta: { roles: ['client'] },
        component: () => import('../views/CreateComplaintPage.vue'),
      },
      {
        path: 'complaints/:id',
        name: 'complaints-detail',
        component: () => import('../views/ComplaintDetailPage.vue'),
        props: true,
      },
      {
        path: 'complaints/:id/edit',
        name: 'complaints-edit',
        component: () => import('../views/EditComplaintPage.vue'),
        props: true,
      },
      {
        path: 'categories',
        name: 'categories',
        meta: { roles: ['admin'] },
        component: () => import('../views/CategoriesPage.vue'),
      },
      {
        path: 'users',
        name: 'users',
        meta: { roles: ['admin'] },
        component: () => import('../views/UsersPage.vue'),
      },
      {
        path: 'reports',
        name: 'reports',
        meta: { roles: ['admin', 'agent'] },
        component: () => import('../views/ReportsPage.vue'),
      },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

/**
 * Role rules must come from the leaf route record only. Merged `to.meta` can incorrectly
 * keep `roles` from another child of the same parent, which blocked clients from `/dashboard`.
 */
function rolesRequiredForRoute(to) {
  for (let i = to.matched.length - 1; i >= 0; i--) {
    const meta = to.matched[i]?.meta
    if (meta && Object.prototype.hasOwnProperty.call(meta, 'roles')) {
      return meta.roles
    }
  }
  return null
}

router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  const needsAuth = to.matched.some((r) => r.meta.requiresAuth)
  if (needsAuth) {
    if (!auth.token) {
      return next({ name: 'login', query: { redirect: to.fullPath } })
    }
    if (!auth.user) {
      try {
        await auth.fetchMe()
      } catch {
        await auth.logout()
        return next({ name: 'login', query: { redirect: to.fullPath } })
      }
    }
  }

  if (to.meta.guestOnly && auth.token) {
    return next({ name: 'dashboard' })
  }

  const roles = rolesRequiredForRoute(to)
  if (Array.isArray(roles) && roles.length > 0) {
    const ok = roles.some((r) => auth.user?.role === r)
    if (!ok) {
      return next({ name: 'dashboard' })
    }
  }

  next()
})

export default router
