import type { ContentStatus, ISODateString } from '@/core/types/api'

/** Mirrors backend app/Enums and app/Http/Resources/Admin/*. */

export type RoleName = 'super_admin' | 'admin' | 'editor' | 'author'
export type UserStatus = 'active' | 'suspended'

export type Permission =
  | 'pages.view'
  | 'pages.create'
  | 'pages.update'
  | 'pages.delete'
  | 'pages.publish'
  | 'posts.view'
  | 'posts.create'
  | 'posts.update.own'
  | 'posts.update.any'
  | 'posts.delete.own'
  | 'posts.delete.any'
  | 'posts.publish'
  | 'categories.manage'
  | 'media.view'
  | 'media.upload'
  | 'media.delete.any'
  | 'messages.view'
  | 'messages.delete'
  | 'content.manage'
  | 'settings.manage'
  | 'users.manage'
  | 'audit.view'

/** One editable part of the public site (backend: SiteSectionResource). */
export interface AdminSection {
  key: import('@/modules/public/content/sections').SectionKey
  data: unknown
  updated_by: Ref | null
  updated_at: ISODateString | null
}

export interface AuthUser {
  id: number
  name: string
  email: string
  roles: RoleName[]
  permissions: Permission[]
}

export interface Ref {
  id: number
  name: string
}

export interface AdminMedia {
  id: number
  uuid: string
  url: string
  original_name: string
  mime_type: string
  size: number
  width: number | null
  height: number | null
  alt_text: string | null
  uploaded_by?: Ref | null
  created_at: ISODateString
}

export interface AdminPage {
  id: number
  title: string
  slug: string
  excerpt: string | null
  content: string | null
  status: ContentStatus
  published_at: ISODateString | null
  featured_media?: AdminMedia | null
  author?: Ref | null
  meta_title: string | null
  meta_description: string | null
  created_at: ISODateString
  updated_at: ISODateString
}

export interface PagePayload {
  title: string
  slug?: string | null
  excerpt?: string | null
  content?: string | null
  status: ContentStatus
  published_at?: ISODateString | null
  featured_media_id?: number | null
  meta_title?: string | null
  meta_description?: string | null
}

export interface AdminPost extends Omit<AdminPage, 'author'> {
  is_featured: boolean
  category?: (Ref & { slug: string }) | null
  author?: Ref | null
}

export interface PostPayload extends PagePayload {
  category_id?: number | null
  is_featured?: boolean
}

export interface AdminCategory {
  id: number
  parent_id: number | null
  name: string
  slug: string
  description: string | null
  sort_order: number
  is_active: boolean
  meta_title: string | null
  meta_description: string | null
  posts_count?: number
  created_at: ISODateString
  updated_at: ISODateString
}

export interface CategoryPayload {
  name: string
  slug?: string | null
  parent_id?: number | null
  description?: string | null
  sort_order?: number
  is_active?: boolean
  meta_title?: string | null
  meta_description?: string | null
}

export interface AdminUser {
  id: number
  name: string
  email: string
  status: UserStatus
  roles?: RoleName[]
  last_login_at: ISODateString | null
  created_at: ISODateString
}

export interface UserPayload {
  name: string
  email: string
  password?: string
  password_confirmation?: string
  status: UserStatus
  roles: RoleName[]
}

export interface AdminSetting {
  group: string
  key: string
  value: unknown
  is_public: boolean
}

export interface ContactMessage {
  id: number
  name: string
  email: string
  subject: string | null
  message: string
  read_at: ISODateString | null
  created_at: ISODateString
}

export interface AuditLog {
  id: number
  action: string
  user?: Ref | null
  subject_type: string | null
  subject_id: number | null
  old_values: Record<string, unknown> | null
  new_values: Record<string, unknown> | null
  ip_address: string | null
  created_at: ISODateString
}
