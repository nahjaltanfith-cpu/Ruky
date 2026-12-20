import type { Permission } from './types'

export interface NavItem {
  label: string
  route: string
  /** Shown when the user has any of these permissions. */
  permissions: Permission[]
}

/** Sidebar entries. Each route's `meta.permissions` uses the same lists. */
export const adminNavigation: NavItem[] = [
  { label: 'المقالات', route: 'admin.posts', permissions: ['posts.view'] },
  { label: 'الصفحات', route: 'admin.pages', permissions: ['pages.view'] },
  { label: 'الأقسام', route: 'admin.categories', permissions: ['categories.manage'] },
  { label: 'الوسائط', route: 'admin.media', permissions: ['media.view'] },
  { label: 'الرسائل', route: 'admin.messages', permissions: ['messages.view'] },
  { label: 'المستخدمون', route: 'admin.users', permissions: ['users.manage'] },
  { label: 'الإعدادات', route: 'admin.settings', permissions: ['settings.manage'] },
  { label: 'سجل العمليات', route: 'admin.audit', permissions: ['audit.view'] },
]
