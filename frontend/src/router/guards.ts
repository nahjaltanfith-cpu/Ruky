import type { LocationQueryValue, NavigationGuardWithThis, RouteLocationRaw } from 'vue-router'
import { useAuthStore } from '@/modules/admin/stores/auth'
import type { Permission } from '@/modules/admin/types'
import './meta'

/**
 * Only same-app paths are accepted as ?redirect= targets (no open redirect
 * to another site, e.g. "//evil.example" or "https://...").
 */
export function safeRedirect(
  value: LocationQueryValue | LocationQueryValue[] | undefined,
): RouteLocationRaw {
  const target = Array.isArray(value) ? value[0] : value
  if (typeof target === 'string' && /^\/admin(?:\/|$)/.test(target) && !target.startsWith('//')) {
    return target
  }
  return { name: 'admin.dashboard' }
}

/**
 * UX guard for CMS routes. It hides screens the user cannot use; the API
 * still authorises every request on its own.
 */
export const authGuard: NavigationGuardWithThis<undefined> = async (to) => {
  const needsAuth = to.matched.some((r) => r.meta.requiresAuth)
  const guestOnly = to.matched.some((r) => r.meta.guestOnly)
  if (!needsAuth && !guestOnly) return true

  const auth = useAuthStore()
  await auth.fetchUser()

  if (needsAuth && !auth.isAuthenticated) {
    return { name: 'admin.login', query: { redirect: to.fullPath } }
  }

  if (guestOnly && auth.isAuthenticated) {
    return { name: 'admin.dashboard' }
  }

  const required = to.matched.flatMap((r): Permission[] => r.meta.permissions ?? [])
  if (required.length > 0 && !auth.canAny(required)) {
    return { name: 'admin.forbidden' }
  }

  return true
}
