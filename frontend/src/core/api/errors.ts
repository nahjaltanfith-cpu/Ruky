import type { ValidationErrors } from '@/core/types/api'

export type ApiErrorKind =
  | 'unauthenticated' // 401
  | 'forbidden' // 403
  | 'not_found' // 404
  | 'csrf' // 419
  | 'validation' // 422
  | 'rate_limited' // 429
  | 'server' // 5xx
  | 'network' // no response
  | 'unknown'

/** Every failed API call is turned into this one error type. */
export class ApiError extends Error {
  constructor(
    public readonly kind: ApiErrorKind,
    message: string,
    public readonly status: number | null = null,
    public readonly errors: ValidationErrors = {},
    public readonly retryAfterSeconds: number | null = null,
  ) {
    super(message)
    this.name = 'ApiError'
  }

  /** First validation message for a field, if any. */
  field(name: string): string | undefined {
    return this.errors[name]?.[0]
  }
}

export function kindFromStatus(status: number): ApiErrorKind {
  if (status === 401) return 'unauthenticated'
  if (status === 403) return 'forbidden'
  if (status === 404) return 'not_found'
  if (status === 419) return 'csrf'
  if (status === 422) return 'validation'
  if (status === 429) return 'rate_limited'
  if (status >= 500) return 'server'
  return 'unknown'
}

/** Messages shown to users. Server details are never shown for 5xx. */
export const defaultMessages: Record<ApiErrorKind, string> = {
  unauthenticated: 'انتهت الجلسة، سجّل الدخول من جديد.',
  forbidden: 'ليست لديك صلاحية لتنفيذ هذا الإجراء.',
  not_found: 'العنصر المطلوب غير موجود.',
  csrf: 'انتهت صلاحية الصفحة، أعد المحاولة.',
  validation: 'تحقق من الحقول المدخلة.',
  rate_limited: 'محاولات كثيرة، انتظر قليلًا ثم أعد المحاولة.',
  server: 'حدث خطأ في الخادم، حاول لاحقًا.',
  network: 'تعذّر الاتصال بالخادم، تحقق من الإنترنت.',
  unknown: 'حدث خطأ غير متوقع.',
}
