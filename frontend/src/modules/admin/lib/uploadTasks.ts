import { mediaApi } from '../api'
import type { useUploads } from '../composables/useUploads'
import type { SiteDocument } from '@/modules/public/content/sections'
import { checkFile, prepareImage, sitePath, type UploadKind } from './media'
import { renderPdfPages } from './pdfPages'

type Uploads = ReturnType<typeof useUploads>

/** Check → shrink to WebP when large → upload with progress. Resolves the stored site path, or null. */
export function uploadImage(uploads: Uploads, file: File, kind: Exclude<UploadKind, 'pdf'> = 'image'): Promise<string | null> {
  return uploads.start(file, kind, async (item) => {
    const problem = checkFile(file, kind)
    if (problem) throw new Error(problem)
    item.stage = 'يجهّز الصورة…'
    const ready = await prepareImage(file, kind)
    item.size = ready.size
    item.stage = 'يرفع الصورة…'
    const media = await mediaApi.uploadWithProgress(ready, {
      signal: item.controller.signal,
      onProgress: (f) => (item.progress = f * 0.98),
    })
    return sitePath(media.url)
  })
}

/**
 * Upload one PDF: the file, then each page as an image, so the site can show the document on any phone.
 * Resolves the stored document, or null (failed or cancelled: the reason shows in the upload list).
 */
export function uploadPdf(uploads: Uploads, file: File): Promise<SiteDocument | null> {
  return uploads.start(file, 'pdf', async (item) => {
    const problem = checkFile(file, 'pdf')
    if (problem) throw new Error(problem)
    const signal = item.controller.signal
    item.stage = 'يرفع الملف…'
    const media = await mediaApi.uploadWithProgress(file, { signal, onProgress: (f) => (item.progress = f * 0.3) })
    item.stage = 'يحوّل الصفحات إلى صور…'
    const pages = await renderPdfPages(
      file,
      (done, total) => {
        item.stage = `يحوّل الصفحات إلى صور (${done} من ${total})…`
        item.progress = 0.3 + (0.2 * done) / total
      },
      signal,
    )
    const paths: string[] = []
    for (const [i, page] of pages.entries()) {
      item.stage = `يرفع صور الصفحات (${i + 1} من ${pages.length})…`
      const m = await mediaApi.uploadWithProgress(page, {
        signal,
        onProgress: (f) => (item.progress = 0.5 + (0.5 * (i + f)) / pages.length),
      })
      paths.push(sitePath(m.url))
    }
    return { href: sitePath(media.url), pages: paths, size: file.size }
  })
}
