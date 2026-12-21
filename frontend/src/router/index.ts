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

/**
 * Canonical URL and og:url follow the current page (SEO: a fixed "/" told search engines that every page
 * is a copy of the home page). Query and hash are left out. The 404 page gets no canonical.
 */
router.afterEach((to) => {
  let link = document.head.querySelector<HTMLLinkElement>('link[rel="canonical"]')
  if (to.name === 'not-found') {
    link?.remove()
    return
  }
  const url = `${window.location.origin}${to.path === '/' ? '/' : to.path.replace(/\/$/, '')}`
  if (!link) {
    link = document.createElement('link')
    link.rel = 'canonical'
    document.head.appendChild(link)
  }
  link.href = url
  document.head.querySelector<HTMLMetaElement>('meta[property="og:url"]')?.setAttribute('content', url)
})

export default router
