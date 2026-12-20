/** Shapes shared by every Laravel API response. */

export interface ResourceResponse<T> {
  data: T
}

export interface PaginationLinks {
  first: string | null
  last: string | null
  prev: string | null
  next: string | null
}

export interface PaginationMeta {
  current_page: number
  from: number | null
  last_page: number
  per_page: number
  to: number | null
  total: number
  path: string
}

export interface Paginated<T> {
  data: T[]
  links: PaginationLinks
  meta: PaginationMeta
}

export type ValidationErrors = Record<string, string[]>

export type ContentStatus = 'draft' | 'published' | 'archived'

export type ISODateString = string
