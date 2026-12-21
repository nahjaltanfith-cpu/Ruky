import { computed, reactive, ref } from 'vue'
import { ApiError, defaultMessages } from '@/core/api/errors'
import type { UploadKind } from '../lib/media'

export interface UploadItem {
  id: number
  name: string
  size: number
  kind: UploadKind
  /** 0 … 1 */
  progress: number
  /** What is happening now, in Arabic: «يرفع الملف…», «يحوّل الصفحات (3 من 12)…». */
  stage: string
  status: 'working' | 'done' | 'error'
  error: string
  controller: AbortController
}

let nextId = 1

/** A queue of uploads shown inside a <FileUploadZone>, each with its own progress and cancel button. */
export function useUploads() {
  const items = ref<UploadItem[]>([])
  const busy = computed(() => items.value.some((i) => i.status === 'working'))

  async function start<T>(file: File, kind: UploadKind, task: (item: UploadItem) => Promise<T>): Promise<T | null> {
    const item = reactive<UploadItem>({
      id: nextId++,
      name: file.name,
      size: file.size,
      kind,
      progress: 0,
      stage: 'يجهّز الملف…',
      status: 'working',
      error: '',
      controller: new AbortController(),
    }) as UploadItem
    items.value = [...items.value, item]
    try {
      const result = await task(item)
      item.status = 'done'
      item.progress = 1
      item.stage = 'اكتمل الرفع'
      window.setTimeout(() => remove(item.id), 1200)
      return result
    } catch (e) {
      if (item.controller.signal.aborted) {
        remove(item.id)
        return null
      }
      // An unexpected failure (not a message from the server) goes to the console too, so it can be traced.
      if (!(e instanceof ApiError)) console.error(e)
      item.status = 'error'
      item.error = uploadError(e)
      return null
    }
  }

  function cancel(id: number): void {
    items.value.find((i) => i.id === id)?.controller.abort()
  }

  function remove(id: number): void {
    items.value = items.value.filter((i) => i.id !== id)
  }

  return { items, busy, start, cancel, remove }
}

/** The server answers in English; the dashboard explains in Arabic what to do. */
export function uploadError(e: unknown): string {
  if (!(e instanceof ApiError)) return e instanceof Error && /[\u0600-\u06FF]/.test(e.message) ? e.message : 'تعذّر تجهيز الملف. حاول مرة أخرى.'
  if (e.kind !== 'validation') return defaultMessages[e.kind]
  const m = Object.values(e.errors)[0]?.[0] ?? ''
  if (/type is not allowed|must be a file of type/i.test(m)) return 'نوع الملف غير مسموح. الصور: JPG أو PNG أو WebP، والوثائق: PDF.'
  if (/could not be read/i.test(m)) return 'تعذّرت قراءة الصورة، وقد يكون الملف تالفًا. جرّب صورة أخرى.'
  if (/px on either side/i.test(m)) return 'أبعاد الصورة كبيرة جدًا (أكثر من 6000 بكسل). صغّرها ثم ارفعها.'
  if (/larger than|greater than|kilobytes/i.test(m)) return 'حجم الملف أكبر من المسموح. اضغطه ثم ارفعه مرة أخرى.'
  return 'لم يقبل الخادم هذا الملف. حاول مرة أخرى أو اختر ملفًا آخر.'
}
