import type { ISODateString } from '@/core/types/api'

/** Mirrors backend app/Http/Resources/Public/*. */

export interface PublicMedia {
  url: string
  alt: string | null
  width: number | null
  height: number | null
  mime_type: string
}

export interface SeoMeta {
  title: string
  description: string | null
}

export interface PublicCategory {
  name: string
  slug: string
  description?: string | null
  meta?: SeoMeta
  children?: PublicCategory[]
}

export interface PublicPost {
  title: string
  slug: string
  excerpt: string | null
  content?: string | null
  is_featured: boolean
  published_at: ISODateString | null
  category?: PublicCategory | null
  author?: { name: string } | null
  image?: PublicMedia | null
  meta: SeoMeta
}

export interface PublicPage {
  title: string
  slug: string
  excerpt: string | null
  content: string | null
  published_at: ISODateString | null
  updated_at: ISODateString | null
  image?: PublicMedia | null
  meta: SeoMeta
}

/** { group: { key: value } } — only settings marked public on the server. */
export type PublicSettings = Record<string, Record<string, unknown>>

export interface ContactPayload {
  name: string
  email: string
  subject?: string
  message: string
  /** Honeypot: must stay empty. */
  website?: string
}
