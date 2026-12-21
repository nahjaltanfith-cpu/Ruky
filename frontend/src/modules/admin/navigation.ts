import type { Component } from 'vue'
import { FileText, History, Image, Mail, Newspaper, Settings, Tags, Users } from 'lucide-vue-next'
import type { Permission } from './types'

export interface NavItem {
  label: string
  route: string
  icon: Component
  /** Shown when the user has any of these permissions. */
  permissions: Permission[]
}

/** Sidebar «الإدارة» entries. Each route's `meta.permissions` uses the same lists. Site pages come from content/schemas.ts. */
export const adminNavigation: NavItem[] = [
  { label: 'المقالات', route: 'admin.posts', icon: Newspaper, permissions: ['posts.view'] },
  { label: 'الصفحات', route: 'admin.pages', icon: FileText, permissions: ['pages.view'] },
  { label: 'الأقسام', route: 'admin.categories', icon: Tags, permissions: ['categories.manage'] },
  { label: 'الوسائط', route: 'admin.media', icon: Image, permissions: ['media.view'] },
  { label: 'الرسائل', route: 'admin.messages', icon: Mail, permissions: ['messages.view'] },
  { label: 'المستخدمون', route: 'admin.users', icon: Users, permissions: ['users.manage'] },
  { label: 'الإعدادات', route: 'admin.settings', icon: Settings, permissions: ['settings.manage'] },
  { label: 'سجل العمليات', route: 'admin.audit', icon: History, permissions: ['audit.view'] },
]
