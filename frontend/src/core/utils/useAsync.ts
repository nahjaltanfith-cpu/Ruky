import { ref, shallowRef, type Ref, type ShallowRef } from 'vue'
import { ApiError, defaultMessages } from '@/core/api/errors'

export interface AsyncState<T, TArgs extends unknown[]> {
  data: ShallowRef<T | null>
  error: ShallowRef<ApiError | null>
  loading: Ref<boolean>
  run: (...args: TArgs) => Promise<T | null>
}

/**
 * Runs an API call and tracks data / loading / error. Out-of-order
 * responses are dropped: only the latest call may write the state.
 */
export function useAsync<T, TArgs extends unknown[]>(
  fn: (...args: TArgs) => Promise<T>,
): AsyncState<T, TArgs> {
  const data = shallowRef<T | null>(null)
  const error = shallowRef<ApiError | null>(null)
  const loading = ref(false)
  let callId = 0

  async function run(...args: TArgs): Promise<T | null> {
    const id = ++callId
    loading.value = true
    error.value = null
    try {
      const result = await fn(...args)
      if (id === callId) data.value = result
      return result
    } catch (e) {
      if (id === callId) {
        error.value = e instanceof ApiError ? e : new ApiError('unknown', defaultMessages.unknown)
      }
      return null
    } finally {
      if (id === callId) loading.value = false
    }
  }

  return { data, error, loading, run }
}
