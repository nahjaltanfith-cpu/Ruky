import { reactive, ref } from 'vue'
import { useAsync } from '@/core/utils/useAsync'

/**
 * Create/edit form for an admin resource. `toForm` maps the API resource
 * into the payload shape; errors (422) are exposed per field.
 */
export function useResourceForm<T extends { id: number }, TPayload extends object>(options: {
  empty: () => TPayload
  toForm: (item: T) => TPayload
  get: (id: number) => Promise<T>
  create: (payload: TPayload) => Promise<T>
  update: (id: number, payload: TPayload) => Promise<T>
}) {
  const form = reactive(options.empty()) as TPayload
  const id = ref<number | null>(null)

  const loader = useAsync(options.get)
  const saver = useAsync((payload: TPayload) =>
    id.value === null ? options.create(payload) : options.update(id.value, payload),
  )

  async function load(itemId: number): Promise<void> {
    const item = await loader.run(itemId)
    if (item) {
      id.value = item.id
      Object.assign(form, options.toForm(item))
    }
  }

  async function save(): Promise<T | null> {
    const saved = await saver.run({ ...form })
    if (saved) id.value = saved.id
    return saved
  }

  return {
    form,
    id,
    load,
    save,
    loading: loader.loading,
    loadError: loader.error,
    saving: saver.loading,
    saveError: saver.error,
  }
}
