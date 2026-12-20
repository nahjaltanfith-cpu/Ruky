import { watch, type MaybeRefOrGetter, toValue } from 'vue'
import { useAsync } from '@/core/utils/useAsync'
import { publicApi } from '../api/content'

/** Loads a post by slug and reloads when the slug changes. */
export function usePost(slug: MaybeRefOrGetter<string>) {
  const state = useAsync(publicApi.post)
  watch(
    () => toValue(slug),
    (s) => state.run(s),
    { immediate: true },
  )
  return state
}

export function usePage(slug: MaybeRefOrGetter<string>) {
  const state = useAsync(publicApi.page)
  watch(
    () => toValue(slug),
    (s) => state.run(s),
    { immediate: true },
  )
  return state
}

export function usePosts(params: MaybeRefOrGetter<{ category?: string; page?: number }>) {
  const state = useAsync(publicApi.posts)
  watch(
    () => ({ ...toValue(params) }),
    (p) => state.run(p),
    { immediate: true, deep: true },
  )
  return state
}
