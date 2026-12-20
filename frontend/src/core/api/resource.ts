import type { Paginated, ResourceResponse } from '@/core/types/api'
import { http } from './client'

export type QueryParams = Record<string, string | number | boolean | null | undefined>

/** Drops empty values so they are not sent as "?search=". */
function clean(params: QueryParams = {}): QueryParams {
  return Object.fromEntries(
    Object.entries(params).filter(([, v]) => v !== '' && v !== null && v !== undefined),
  )
}

export interface ResourceApi<T, TPayload> {
  list(params?: QueryParams): Promise<Paginated<T>>
  get(id: number): Promise<T>
  create(payload: TPayload): Promise<T>
  update(id: number, payload: TPayload): Promise<T>
  remove(id: number): Promise<void>
}

/** Standard CRUD client for an admin apiResource route (DRY across modules). */
export function createResourceApi<T, TPayload>(basePath: string): ResourceApi<T, TPayload> {
  return {
    async list(params) {
      const { data } = await http.get<Paginated<T>>(basePath, { params: clean(params) })
      return data
    },
    async get(id) {
      const { data } = await http.get<ResourceResponse<T>>(`${basePath}/${id}`)
      return data.data
    },
    async create(payload) {
      const { data } = await http.post<ResourceResponse<T>>(basePath, payload)
      return data.data
    },
    async update(id, payload) {
      const { data } = await http.put<ResourceResponse<T>>(`${basePath}/${id}`, payload)
      return data.data
    },
    async remove(id) {
      await http.delete(`${basePath}/${id}`)
    },
  }
}

export { clean as cleanParams }
