import { ensureCsrfCookie, http } from '@/core/api/client'
import type { ResourceResponse } from '@/core/types/api'
import type { AuthUser } from '../types'

const base = '/api/v1/auth'

export interface Credentials {
  email: string
  password: string
  remember?: boolean
}

export const authApi = {
  async login(credentials: Credentials): Promise<AuthUser> {
    await ensureCsrfCookie()
    const { data } = await http.post<ResourceResponse<AuthUser>>(`${base}/login`, credentials)
    return data.data
  },

  async me(): Promise<AuthUser> {
    const { data } = await http.get<ResourceResponse<AuthUser>>(`${base}/me`)
    return data.data
  },

  async logout(): Promise<void> {
    await http.post(`${base}/logout`)
  },
}
