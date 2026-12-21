/**
 * Renders each page of a PDF to a WebP image, in the browser, so the governance page can show documents
 * as page images (the same on every phone) without any PDF tool on the server.
 * pdf.js is loaded only here (the governance screen), never on the public site. The legacy build carries
 * the polyfills (e.g. Uint8Array.toHex) older browsers lack; the modern build fails there with "toHex is not a function".
 */

const TARGET_WIDTH = 1600
export const MAX_PAGES = 120 // backend rule: folders.*.files.*.pages max:120

export async function renderPdfPages(
  file: File,
  onPage: (done: number, total: number) => void,
  signal?: AbortSignal,
): Promise<File[]> {
  const pdfjs = await import('pdfjs-dist/legacy/build/pdf.mjs')
  const worker = await import('pdfjs-dist/legacy/build/pdf.worker.min.mjs?url')
  pdfjs.GlobalWorkerOptions.workerSrc = worker.default

  const task = pdfjs.getDocument({ data: new Uint8Array(await file.arrayBuffer()) })
  const doc = await task.promise
  try {
    if (doc.numPages > MAX_PAGES) {
      throw new Error(`الملف فيه ${doc.numPages} صفحة، والحد ${MAX_PAGES} صفحة. قسّمه إلى ملفين.`)
    }
    const pages: File[] = []
    for (let n = 1; n <= doc.numPages; n++) {
      if (signal?.aborted) throw new DOMException('aborted', 'AbortError')
      const page = await doc.getPage(n)
      const base = page.getViewport({ scale: 1 })
      const viewport = page.getViewport({ scale: Math.min(TARGET_WIDTH / base.width, 3) })
      const canvas = document.createElement('canvas')
      canvas.width = Math.ceil(viewport.width)
      canvas.height = Math.ceil(viewport.height)
      await page.render({ canvas, viewport }).promise
      const blob = await new Promise<Blob | null>((resolve) => canvas.toBlob(resolve, 'image/webp', 0.82))
      page.cleanup()
      if (!blob) throw new Error('تعذّر تحويل إحدى صفحات الملف إلى صورة.')
      pages.push(new File([blob], `page-${String(n).padStart(2, '0')}.webp`, { type: 'image/webp' }))
      onPage(n, doc.numPages)
    }
    return pages
  } finally {
    await task.destroy() // pdf.js 6: the loading task owns the worker and the document
  }
}
