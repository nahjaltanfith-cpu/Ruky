import { computed, ref, watch } from 'vue'
import { ApiError } from '@/core/api/errors'
import type { SectionKey } from '@/modules/public/content/sections'
import { blockFields, type Block } from '../content/schemas'
import { serverErrors, validateFields, type Errors } from '../content/validate'
import { useCmsSections } from '../stores/sections'
import { useConfirm } from './useConfirm'
import { useToast } from './useToast'

/**
 * Editing one block: a draft copy of its whole section (only the block's fields are on screen; the rest is
 * saved back unchanged), the dirty check, checks before saving, and the question before throwing work away.
 * Used by the form drawer and by the visual editor.
 */
export function useSectionDraft(onDraft?: (key: SectionKey, data: unknown) => void) {
  const store = useCmsSections()
  const toast = useToast()
  const { confirm } = useConfirm()

  const block = ref<Block | null>(null)
  const draft = ref<Record<string, unknown> | null>(null)
  const original = ref('')
  const errors = ref<Errors>({})
  const saving = ref(false)

  const dirty = computed(() => !!draft.value && JSON.stringify(draft.value) !== original.value)

  watch(
    draft,
    (d) => {
      if (d && block.value) onDraft?.(block.value.section, d)
    },
    { deep: true },
  )

  /** Asks first when the open block has unsaved changes. Resolves false when the user stays. */
  async function release(): Promise<boolean> {
    if (!dirty.value) return true
    return confirm({
      title: 'ترك التعديل بدون حفظ؟',
      message: 'عدّلت في هذا الجزء ولم تحفظ بعد. إذا تركته الآن ستضيع التعديلات.',
      confirmLabel: 'اتركه بدون حفظ',
      danger: true,
    })
  }

  async function open(next: Block): Promise<boolean> {
    if (block.value && !(await release())) return false
    const previous = block.value
    block.value = next
    draft.value = store.copy(next.section) as unknown as Record<string, unknown>
    original.value = JSON.stringify(draft.value)
    errors.value = {}
    if (previous && previous.section !== next.section) onDraft?.(previous.section, null)
    return true
  }

  async function close(): Promise<boolean> {
    if (!(await release())) return false
    if (block.value) onDraft?.(block.value.section, null)
    block.value = null
    draft.value = null
    errors.value = {}
    return true
  }

  async function save(): Promise<boolean> {
    if (!block.value || !draft.value) return false
    errors.value = validateFields(blockFields(block.value), draft.value)
    if (Object.keys(errors.value).length) {
      toast.error('راجع الخانات المعلّمة بالأحمر ثم احفظ.')
      return false
    }
    saving.value = true
    try {
      await store.save(block.value.section, draft.value as never)
      draft.value = store.copy(block.value.section) as unknown as Record<string, unknown>
      original.value = JSON.stringify(draft.value)
      toast.success('تم الحفظ، والتعديل ظاهر على الموقع الآن.')
      return true
    } catch (e) {
      if (e instanceof ApiError && e.kind === 'validation') {
        errors.value = serverErrors(e.errors)
        toast.error('لم يُحفظ: راجع الخانات المعلّمة بالأحمر.')
      } else {
        toast.error(e instanceof Error ? e.message : 'تعذّر الحفظ.')
      }
      return false
    } finally {
      saving.value = false
    }
  }

  return { block, draft, errors, saving, dirty, open, close, save, release }
}
