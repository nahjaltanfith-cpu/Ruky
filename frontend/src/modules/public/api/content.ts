import { http } from '@/core/api/client'
import { cleanParams } from '@/core/api/resource'
import type { Paginated, ResourceResponse } from '@/core/types/api'
import type {
  ContactPayload,
  PublicCategory,
  PublicPage,
  PublicPost,
  PublicSettings,
} from '../types'
import type { SectionKey } from '../content/sections'

/** Read-only public endpoints (/api/v1/public). */
const base = '/api/v1/public'

export const publicApi = {
  async settings(): Promise<PublicSettings> {
    const { data } = await http.get<ResourceResponse<PublicSettings>>(`${base}/settings`)
    return data.data
  },

  /**
   * Editable site parts as { key: data }; keys never saved in the CMS are missing.
   * Plain fetch (not axios) on purpose: index.html preloads this URL, and only a fetch() with the same
   * mode/credentials picks up that early response, so pages can render without waiting a round trip.
   */
  async sections(): Promise<Partial<Record<SectionKey, unknown>>> {
    const res = await fetch(`${import.meta.env.VITE_API_URL ?? ''}${base}/sections`, {
      headers: { Accept: 'application/json' },
    })
    if (!res.ok) throw new Error(`sections: HTTP ${res.status}`)
    const body = (await res.json()) as ResourceResponse<Partial<Record<SectionKey, unknown>>>
    return body.data
  },

  async categories(): Promise<PublicCategory[]> {
    const { data } = await http.get<ResourceResponse<PublicCategory[]>>(`${base}/categories`)
    return data.data
  },

  async category(slug: string): Promise<PublicCategory> {
    const { data } = await http.get<ResourceResponse<PublicCategory>>(
      `${base}/categories/${encodeURIComponent(slug)}`,
    )
    return data.data
  },

  async posts(params: { category?: string; page?: number; per_page?: number } = {}) {
    const { data } = await http.get<Paginated<PublicPost>>(`${base}/posts`, {
      params: cleanParams(params),
    })
    return data
  },

  async post(slug: string): Promise<PublicPost> {
    const { data } = await http.get<ResourceResponse<PublicPost>>(
      `${base}/posts/${encodeURIComponent(slug)}`,
    )
    return data.data
  },

  async page(slug: string): Promise<PublicPage> {
    const { data } = await http.get<ResourceResponse<PublicPage>>(
      `${base}/pages/${encodeURIComponent(slug)}`,
    )
    return data.data
  },

  async contact(payload: ContactPayload): Promise<void> {
    await http.post(`${base}/contact`, payload)
  },
}
