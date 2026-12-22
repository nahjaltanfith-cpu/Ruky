import { ensureCsrfCookie, http } from '@/core/api/client'
import type { ResourceResponse } from '@/core/types/api'
import type { AuthUser } from '../types'

const base = '/api/v1/auth'

export interface Credentials {
  email: string
  password: string
  remember?: boolean
}

export interface PasswordChange {
  current_password: string
  password: string
  password_confirmation: string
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

  /** «حسابي»: the signed-in user's own display name. */
  async updateProfile(name: string): Promise<AuthUser> {
    const { data } = await http.put<ResourceResponse<AuthUser>>(`${base}/profile`, { name })
    return data.data
  },

  /** «حسابي»: a new password, with the current one as proof. */
  async updatePassword(payload: PasswordChange): Promise<void> {
    await http.put(`${base}/password`, payload)
  },

  async logout(): Promise<void> {
    await http.post(`${base}/logout`)
  },
}
