import 'vue-router'
import type { Permission } from '@/modules/admin/types'

/** Typed route meta used by the navigation guard. */
declare module 'vue-router' {
  interface RouteMeta {
    /** Route needs a signed-in CMS user. */
    requiresAuth?: boolean
    /** Only for signed-out users (login page). */
    guestOnly?: boolean
    /** User needs at least one of these permissions. */
    permissions?: Permission[]
    /** Breadcrumb and tab title for a dashboard screen that is not in the sidebar's «الإدارة» list. */
    title?: string
  }
}


