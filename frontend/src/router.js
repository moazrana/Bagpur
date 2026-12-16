import { createRouter, createWebHistory } from 'vue-router'
import { adminToken } from './lib/api'

const routes = [
  { path: '/', component: () => import('./views/Home.vue') },
  { path: '/shop', component: () => import('./views/Shop.vue') },
  { path: '/bag/:slug', component: () => import('./views/Product.vue') },
  { path: '/cart', component: () => import('./views/Cart.vue') },
  { path: '/checkout', component: () => import('./views/Checkout.vue') },
  { path: '/order/:number', component: () => import('./views/OrderDone.vue') },
  { path: '/track', component: () => import('./views/Track.vue') },
  { path: '/admin/login', component: () => import('./views/admin/Login.vue'), meta: { admin: true, public: true } },
  {
    path: '/admin',
    component: () => import('./views/admin/Layout.vue'),
    meta: { admin: true },
    children: [
      { path: '', component: () => import('./views/admin/Dashboard.vue') },
      { path: 'orders', component: () => import('./views/admin/Orders.vue') },
      { path: 'orders/:id', component: () => import('./views/admin/OrderDetail.vue') },
      { path: 'products', component: () => import('./views/admin/Products.vue') },
      { path: 'products/new', component: () => import('./views/admin/ProductForm.vue') },
      { path: 'products/:id', component: () => import('./views/admin/ProductForm.vue') },
      { path: 'coupons', component: () => import('./views/admin/Coupons.vue') },
      { path: 'settings', component: () => import('./views/admin/Settings.vue') },
    ],
  },
  { path: '/:pathMatch(.*)*', component: () => import('./views/NotFound.vue') },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, saved) {
    if (saved) return saved
    if (to.hash) return { el: to.hash }
    if (to.path === from.path) return false
    return { top: 0 }
  },
})

router.beforeEach((to) => {
  if (to.meta.admin && !to.meta.public && !adminToken.get()) return '/admin/login'
})

export default router
