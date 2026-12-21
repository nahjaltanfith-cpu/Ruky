import { http } from '@/core/api/client'
import { createResourceApi, cleanParams, type QueryParams } from '@/core/api/resource'
import type { Paginated, ResourceResponse } from '@/core/types/api'
import type {
  AdminCategory,
  AdminMedia,
  AdminPage,
  AdminPost,
  AdminSection,
  AdminSetting,
  AdminUser,
  AuditLog,
  CategoryPayload,
  ContactMessage,
  PagePayload,
  PostPayload,
  UserPayload,
} from '../types'
import type { SectionKey } from '@/modules/public/content/sections'

/** Admin endpoints (/api/v1/admin). */
const base = '/api/v1/admin'

export const pagesApi = createResourceApi<AdminPage, PagePayload>(`${base}/pages`)
export const postsApi = createResourceApi<AdminPost, PostPayload>(`${base}/posts`)
export const usersApi = createResourceApi<AdminUser, UserPayload>(`${base}/users`)

const categoryCrud = createResourceApi<AdminCategory, CategoryPayload>(`${base}/categories`)

export const categoriesApi = {
  get: categoryCrud.get,
  create: categoryCrud.create,
  update: categoryCrud.update,
  remove: categoryCrud.remove,
  /** Not paginated: categories are a small tree. */
  async all(): Promise<AdminCategory[]> {
    const { data } = await http.get<ResourceResponse<AdminCategory[]>>(`${base}/categories`)
    return data.data
  },
}

export const mediaApi = {
  async list(params?: QueryParams): Promise<Paginated<AdminMedia>> {
    const { data } = await http.get<Paginated<AdminMedia>>(`${base}/media`, {
      params: cleanParams(params),
    })
    return data
  },
  async upload(file: File, altText?: string): Promise<AdminMedia> {
    const body = new FormData()
    body.append('file', file)
    if (altText) body.append('alt_text', altText)
    const { data } = await http.post<ResourceResponse<AdminMedia>>(`${base}/media`, body)
    return data.data
  },
  /** Upload with progress (0 … 1) and cancel support; used by the CMS upload zones. */
  async uploadWithProgress(
    file: File,
    options: { onProgress?: (fraction: number) => void; signal?: AbortSignal } = {},
  ): Promise<AdminMedia> {
    const body = new FormData()
    body.append('file', file)
    const { data } = await http.post<ResourceResponse<AdminMedia>>(`${base}/media`, body, {
      signal: options.signal,
      timeout: 0,
      onUploadProgress: (e) => {
        if (e.total) options.onProgress?.(e.loaded / e.total)
      },
    })
    return data.data
  },
  async updateAlt(id: number, altText: string | null): Promise<AdminMedia> {
    const { data } = await http.put<ResourceResponse<AdminMedia>>(`${base}/media/${id}`, {
      alt_text: altText,
    })
    return data.data
  },
  async remove(id: number): Promise<void> {
    await http.delete(`${base}/media/${id}`)
  },
}

/** Editable parts of the public site (backend: SiteSectionController). */
export const sectionsApi = {
  async all(): Promise<AdminSection[]> {
    const { data } = await http.get<ResourceResponse<AdminSection[]>>(`${base}/sections`)
    return data.data
  },
  async save(key: SectionKey, payload: unknown): Promise<AdminSection> {
    const { data } = await http.put<ResourceResponse<AdminSection>>(`${base}/sections/${key}`, payload)
    return data.data
  },
}

export const settingsApi = {
  async all(): Promise<AdminSetting[]> {
    const { data } = await http.get<ResourceResponse<AdminSetting[]>>(`${base}/settings`)
    return data.data
  },
  async update(settings: Pick<AdminSetting, 'group' | 'key' | 'value'>[]): Promise<AdminSetting[]> {
    const { data } = await http.put<ResourceResponse<AdminSetting[]>>(`${base}/settings`, {
      settings,
    })
    return data.data
  },
}

export const messagesApi = {
  async list(params?: QueryParams): Promise<Paginated<ContactMessage>> {
    const { data } = await http.get<Paginated<ContactMessage>>(`${base}/messages`, {
      params: cleanParams(params),
    })
    return data
  },
  async get(id: number): Promise<ContactMessage> {
    const { data } = await http.get<ResourceResponse<ContactMessage>>(`${base}/messages/${id}`)
    return data.data
  },
  async remove(id: number): Promise<void> {
    await http.delete(`${base}/messages/${id}`)
  },
}

export const auditLogsApi = {
  async list(params?: QueryParams): Promise<Paginated<AuditLog>> {
    const { data } = await http.get<Paginated<AuditLog>>(`${base}/audit-logs`, {
      params: cleanParams(params),
    })
    return data
  },
}
