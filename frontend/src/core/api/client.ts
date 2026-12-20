import axios, { AxiosError, type AxiosInstance, type InternalAxiosRequestConfig } from 'axios'
import type { ValidationErrors } from '@/core/types/api'
import { ApiError, defaultMessages, kindFromStatus } from './errors'

/**
 * The single HTTP client for the app.
 *
 * - Session auth with Sanctum: the session lives in an HttpOnly cookie that
 *   JavaScript cannot read; no token is ever stored in localStorage.
 * - CSRF: axios copies the XSRF-TOKEN cookie into the X-XSRF-TOKEN header.
 * - Every failure becomes an ApiError (401/403/404/419/422/429/5xx).
 */

const baseURL = import.meta.env.VITE_API_URL ?? ''

export const http: AxiosInstance = axios.create({
  baseURL,
  withCredentials: true,
  withXSRFToken: true,
  xsrfCookieName: 'XSRF-TOKEN',
  xsrfHeaderName: 'X-XSRF-TOKEN',
  timeout: 30_000,
  headers: {
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
})

/** Fetches the XSRF cookie; call before the first write (login). */
export function ensureCsrfCookie(): Promise<unknown> {
  return http.get('/sanctum/csrf-cookie')
}

type UnauthenticatedHandler = () => void
let onUnauthenticated: UnauthenticatedHandler | null = null

/** Registered by the admin module so the client does not import the router or stores. */
export function setUnauthenticatedHandler(handler: UnauthenticatedHandler): void {
  onUnauthenticated = handler
}

interface RetriableConfig extends InternalAxiosRequestConfig {
  _csrfRetried?: boolean
}

interface LaravelErrorBody {
  message?: string
  errors?: ValidationErrors
}

http.interceptors.response.use(
  (response) => response,
  async (error: AxiosError<LaravelErrorBody>) => {
    const config = error.config as RetriableConfig | undefined

    if (!error.response) {
      throw new ApiError('network', defaultMessages.network)
    }

    const { status, data, headers } = error.response

    // 419: CSRF token expired. Refresh it and retry the request once.
    if (status === 419 && config && !config._csrfRetried) {
      config._csrfRetried = true
      await ensureCsrfCookie()
      return http.request(config)
    }

    const kind = kindFromStatus(status)

    if (kind === 'unauthenticated') {
      onUnauthenticated?.()
    }

    const retryAfter = Number(headers['retry-after'])
    const message = kind === 'server' || !data?.message ? defaultMessages[kind] : data.message

    throw new ApiError(
      kind,
      message,
      status,
      kind === 'validation' ? (data?.errors ?? {}) : {},
      Number.isFinite(retryAfter) ? retryAfter : null,
    )
  },
)
