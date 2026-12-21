import { mediaApi } from '../api'
import type { useUploads } from '../composables/useUploads'
import { checkFile, prepareImage, sitePath, type UploadKind } from './media'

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
