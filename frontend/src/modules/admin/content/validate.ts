import type { Field } from './schemas'

/**
 * Checks a draft before it is sent, with sentences that say what to do (sharah DESIGN §7: «اكتب العنوان»,
 * not «حقل مطلوب»). The server applies the same limits again.
 * Errors are keyed by path, like the API's: "items.2.title".
 */
export type Errors = Record<string, string>

const isLink = (v: string) =>
  /^\/(?!\/)[A-Za-z0-9\-_/]*(\?[A-Za-z0-9\-_=&]*)?(#[A-Za-z0-9\-_]*)?$/.test(v) || /^https:\/\/[^\s<>"']+$/.test(v)

export function validateFields(fields: Field[], data: Record<string, unknown>, prefix = ''): Errors {
  const errors: Errors = {}
  for (const f of fields) {
    const path = `${prefix}${f.key}`
    const v = data[f.key]
    switch (f.type) {
      case 'text':
      case 'textarea': {
        const text = typeof v === 'string' ? v.trim() : ''
        if (!text && !f.optional) errors[path] = `اكتب ${f.label}.`
        else if (text.length > f.max) errors[path] = `النص أطول من المسموح: ${text.length} حرفًا من ${f.max}.`
        break
      }
      case 'link': {
        const text = typeof v === 'string' ? v.trim() : ''
        if (!text) errors[path] = 'اختر الصفحة التي يذهب إليها الزر.'
        else if (!isLink(text)) errors[path] = 'اكتب عنوانًا يبدأ بـ https:// أو اختر صفحة من القائمة.'
        break
      }
      case 'strings': {
        const list = Array.isArray(v) ? (v as string[]) : []
        if (f.min && list.length < f.min) errors[path] = `أضف ${f.itemLabel} واحدًا على الأقل.`
        list.forEach((item, i) => {
          const text = (item ?? '').trim()
          if (!text) errors[`${path}.${i}`] = `اكتب ${f.itemLabel} ${i + 1} أو احذفه.`
          else if (text.length > f.itemMax) errors[`${path}.${i}`] = `النص أطول من المسموح: ${text.length} حرفًا من ${f.itemMax}.`
        })
        break
      }
      case 'items': {
        const list = Array.isArray(v) ? (v as Record<string, unknown>[]) : []
        if (f.min && list.length < f.min) errors[path] = `أضف ${f.singular} واحدًا على الأقل.`
        if (list.length > f.max) errors[path] = `الحد ${f.max}. احذف ما زاد.`
        list.forEach((item, i) => Object.assign(errors, validateFields(f.fields, item, `${path}.${i}.`)))
        break
      }
      case 'gallery':
        if (Array.isArray(v) && v.length > f.max) errors[path] = `الحد ${f.max} صور.`
        break
      default:
        break
    }
  }
  return errors
}

/** Server errors (English, keyed by path) → one Arabic line per field. */
export function serverErrors(errors: Record<string, string[]>): Errors {
  const out: Errors = {}
  for (const [path, messages] of Object.entries(errors)) {
    const m = messages[0] ?? ''
    out[path] = /uploaded to the site/.test(m)
      ? 'اختر ملفًا مرفوعًا على الموقع.'
      : /page of the site/.test(m)
        ? 'اختر صفحة من القائمة أو عنوانًا يبدأ بـ https://.'
        : /required/.test(m)
          ? 'هذه الخانة مطلوبة.'
          : /greater than|may not be greater|must not have more/.test(m)
            ? 'تجاوزت الحد المسموح.'
            : 'لم يقبل الخادم هذه القيمة. راجعها وحاول مرة أخرى.'
  }
  return out
}
