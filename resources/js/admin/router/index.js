import { createRouter, createWebHistory } from 'vue-router'
import AuthLayout from '../layouts/AuthLayout.vue'
import AdminLayout from '../layouts/AdminLayout.vue'

const routes = [
  {
    path: '/admin/login',
    component: AuthLayout,
    children: [
      { path: '', name: 'Login', component: () => import('../views/auth/Login.vue') }
    ]
  },
  {
    path: '/admin',
    component: AdminLayout,
    meta: { requiresAuth: true },
    children: [
      { path: '', redirect: '/admin/dashboard' },
      { path: 'dashboard', name: 'Dashboard', component: () => import('../views/dashboard/Dashboard.vue') },
      { path: 'users', name: 'UserList', component: () => import('../views/users/UserList.vue') },
      { path: 'users/:id', name: 'UserDetail', component: () => import('../views/users/UserDetail.vue') },
      { path: 'products', name: 'ProductList', component: () => import('../views/products/ProductList.vue') },
      { path: 'products/import', name: 'ProductImport', component: () => import('../views/products/ProductImport.vue') },
      { path: 'products/:id', name: 'ProductDetail', component: () => import('../views/products/ProductDetail.vue') },
      { path: 'workflow', name: 'WorkflowMonitor', component: () => import('../views/workflow/WorkflowMonitor.vue') },
      { path: 'rates', name: 'RateSettings', component: () => import('../views/rates/RateSettings.vue') },
      { path: 'settings', name: 'SystemSettings', component: () => import('../views/settings/SystemSettings.vue') }
    ]
  },
  { path: '/admin/:pathMatch(.*)*', redirect: '/admin/login' }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('admin_token')
  const requiresAuth = to.matched.some(record => record.meta.requiresAuth)

  if (requiresAuth && !token) return next('/admin/login')
  if (to.name === 'Login' && token) return next('/admin/dashboard')
  next()
})

export default router
