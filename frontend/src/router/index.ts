import { createRouter, createWebHistory } from 'vue-router'
import { adminRoutes } from '@/modules/admin/routes'
import { publicRoutes } from '@/modules/public/routes'
import { authGuard } from './guards'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  // Admin first: the public catch-all 404 route must stay last.
  routes: [...adminRoutes, ...publicRoutes],
  scrollBehavior: (_to, _from, saved) => saved ?? { top: 0 },
})

router.beforeEach(authGuard)

export default router
