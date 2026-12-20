import { reactive, watch } from 'vue'
import type { QueryParams } from '@/core/api/resource'
import type { Paginated } from '@/core/types/api'
import { useAsync } from '@/core/utils/useAsync'

/** List screen state: filters + pagination + reload, for any admin resource. */
export function useResourceList<T>(
  fetcher: (params: QueryParams) => Promise<Paginated<T>>,
  initialFilters: QueryParams = {},
) {
  const filters = reactive<QueryParams>({ page: 1, ...initialFilters })
  const { data, loading, error, run } = useAsync(fetcher)

  const reload = () => run({ ...filters })

  watch(filters, reload, { deep: true, immediate: true })

  function setPage(page: number): void {
    filters.page = page
  }

  return { filters, data, loading, error, reload, setPage }
}
