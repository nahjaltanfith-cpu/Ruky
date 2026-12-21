/**
 * Client-side checks and preparation before an upload. They only make the dashboard friendlier: the server
 * inspects every file's real bytes and size again (MediaUploadService).
 */

export const IMAGE_ACCEPT = 'image/jpeg,image/png,image/webp,image/gif,image/avif'
export const ICON_ACCEPT = 'image/png,image/webp'
export const PDF_ACCEPT = 'application/pdf'

/** Same limits as backend/config/cms.php (max_size_kb, max_document_kb). */
const MAX = { image: 5 * 1024 * 1024, pdf: 20 * 1024 * 1024 }

/** Photos are resized to this many pixels on the long side at most, and saved as WebP. */
const MAX_SIDE = 2400

export type UploadKind = 'image' | 'icon' | 'pdf'

/** An error sentence in Arabic, or null when the file can be sent. */
export function checkFile(file: File, kind: UploadKind): string | null {
  const accept = (kind === 'pdf' ? PDF_ACCEPT : kind === 'icon' ? ICON_ACCEPT : IMAGE_ACCEPT).split(',')
  if (!accept.includes(file.type)) {
    if (kind === 'pdf') return 'هذا الملف ليس PDF. احفظه بصيغة PDF ثم ارفعه.'
    if (kind === 'icon') return 'الأيقونة المرفوعة تكون PNG أو WebP بخلفية شفافة. ملفات SVG غير مسموحة لحماية الموقع.'
    return 'نوع الصورة غير مدعوم. استخدم JPG أو PNG أو WebP.'
  }
  const max = kind === 'pdf' ? MAX.pdf : MAX.image
  // Photos larger than the limit are usually fine: they are shrunk to WebP before sending.
  if (kind === 'pdf' && file.size > max) return `حجم الملف أكبر من ${formatSize(max)}. اضغطه ثم ارفعه مرة أخرى.`
  if (kind !== 'pdf' && file.size > max * 4) return `حجم الصورة كبير جدًا (${formatSize(file.size)}). اختر صورة أصغر.`
  return null
}

/**
 * Large photos are scaled down and converted to WebP in the browser (smaller pages for visitors, same
 * rule as the site's own images). GIFs, icons and already-small images are sent as they are.
 */
export async function prepareImage(file: File, kind: UploadKind): Promise<File> {
  if (kind !== 'image' || file.type === 'image/gif' || typeof createImageBitmap !== 'function') return file
  const bitmap = await createImageBitmap(file)
  const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height))
  if (scale === 1 && file.size < 600 * 1024 && file.type === 'image/webp') {
    bitmap.close()
    return file
  }
  const canvas = document.createElement('canvas')
  canvas.width = Math.round(bitmap.width * scale)
  canvas.height = Math.round(bitmap.height * scale)
  canvas.getContext('2d')?.drawImage(bitmap, 0, 0, canvas.width, canvas.height)
  bitmap.close()
  const blob = await new Promise<Blob | null>((resolve) => canvas.toBlob(resolve, 'image/webp', 0.85))
  if (!blob || (blob.size >= file.size && scale === 1)) return file
  return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.webp', { type: 'image/webp' })
}

/** The API returns absolute URLs; the CMS stores site-relative paths (/storage/media/...). */
export function sitePath(url: string): string {
  try {
    return new URL(url, window.location.origin).pathname
  } catch {
    return url
  }
}

/** 1.4 ميغابايت · 320 كيلوبايت (Latin digits, as on the rest of the site). */
export function formatSize(bytes: number): string {
  if (bytes >= 1024 * 1024) return `${(bytes / 1024 / 1024).toFixed(1)} ميغابايت`
  return `${Math.max(1, Math.round(bytes / 1024))} كيلوبايت`
}

/** File name without the extension, as a starting title. */
export function baseName(name: string): string {
  return name.replace(/\.[^.]+$/, '').replace(/[_-]+/g, ' ').trim()
}

/** Short random id for new list entries (programs, folders, files). */
export function shortId(prefix: string): string {
  return `${prefix}-${Math.random().toString(36).slice(2, 8)}`
}
