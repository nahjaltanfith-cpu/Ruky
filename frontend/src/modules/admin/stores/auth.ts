import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { ApiError } from '@/core/api/errors'
import { authApi, type Credentials } from '../api/auth'
import type { AuthUser, Permission, RoleName } from '../types'

/**
 * Who is signed in. Nothing is persisted in localStorage: the session is
 * an HttpOnly cookie, and the user is re-fetched from /me on page load.
 * Permissions here only decide what the UI shows; the API enforces them.
 */
export const useAuthStore = defineStore('auth', () => {
  const user = ref<AuthUser | null>(null)
  const checked = ref(false)
  let pending: Promise<void> | null = null

  const isAuthenticated = computed(() => user.value !== null)

  /** Resolves the current session once; concurrent callers share the request. */
  function fetchUser(): Promise<void> {
    if (checked.value) return Promise.resolve()
    pending ??= authApi
      .me()
      .then((u) => {
        user.value = u
      })
      .catch((e: unknown) => {
        user.value = null
        if (!(e instanceof ApiError) || e.kind !== 'unauthenticated') throw e
      })
      .finally(() => {
        checked.value = true
        pending = null
      })
    return pending
  }

  async function login(credentials: Credentials): Promise<void> {
    user.value = await authApi.login(credentials)
    checked.value = true
  }

  async function logout(): Promise<void> {
    try {
      await authApi.logout()
    } finally {
      reset()
    }
  }

  function reset(): void {
    user.value = null
    checked.value = true
  }

  function can(permission: Permission): boolean {
    return user.value?.permissions.includes(permission) ?? false
  }

  function canAny(permissions: readonly Permission[]): boolean {
    return permissions.some(can)
  }

  function hasRole(role: RoleName): boolean {
    return user.value?.roles.includes(role) ?? false
  }

  async function updateName(name: string): Promise<void> {
    user.value = await authApi.updateProfile(name)
  }

  return { user, checked, isAuthenticated, fetchUser, login, logout, reset, updateName, can, canAny, hasRole }
})
