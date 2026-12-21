<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { Copy, ExternalLink, FileText, ImageOff, Trash2, Upload } from 'lucide-vue-next'
import { mediaApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'
import { uploadError } from '../../composables/useUploads'
import { useConfirm } from '../../composables/useConfirm'
import { useToast } from '../../composables/useToast'
import { useAuthStore } from '../../stores/auth'
import { useCmsSections } from '../../stores/sections'
import { fullDate, timeAgo } from '../../lib/format'
import type { AdminMedia } from '../../types'
import PageHead from '../../components/PageHead.vue'
import AdminPager from '../../components/AdminPager.vue'

/**
 * Every uploaded file. Files the site uses (in any section) cannot be deleted from here:
 * replace or remove them in their section first, so the site never shows a broken image.
 */
const auth = useAuthStore()
const sections = useCmsSections()
const toast = useToast()
const { confirm } = useConfirm()
const { filters, data, loading, error, reload, setPage } = useResourceList(mediaApi.list, { per_page: 24 })

onMounted(() => void sections.load())

const type = computed({
  get: () => (typeof filters.type === 'string' ? filters.type : ''),
  set: (v: string) => {
    filters.type = v || undefined
    filters.page = 1
  },
})

const isImage = (m: AdminMedia) => m.mime_type.startsWith('image/')
const pathOf = (m: AdminMedia) => new URL(m.url, window.location.origin).pathname

/** All text the site's sections hold, to find which files are in use. */
const used = computed(() => JSON.stringify(sections.rows))
const inUse = (m: AdminMedia) => used.value.includes(pathOf(m))

function size(bytes: number): string {
  if (bytes < 1024 * 1024) return `${Math.max(1, Math.round(bytes / 1024))} ك.ب`
  return `${(bytes / 1024 / 1024).toFixed(1)} م.ب`
}

async function copyLink(m: AdminMedia) {
  try {
    await navigator.clipboard.writeText(m.url)
    toast.success('نُسخ رابط الملف.')
  } catch {
    toast.error('تعذّر النسخ. افتح الملف وانسخ الرابط من المتصفح.')
  }
}

async function remove(m: AdminMedia) {
  if (inUse(m)) return
  const ok = await confirm({
    title: 'حذف الملف',
    message: `يُحذف «${m.original_name}» من الخادم، ولا يمكن استرجاعه من اللوحة.`,
    confirmLabel: 'احذف',
    danger: true,
  })
  if (!ok) return
  try {
    await mediaApi.remove(m.id)
    toast.success('حُذف الملف.')
    await reload()
  } catch {
    toast.error('تعذّر حذف الملف. حاول مرة أخرى.')
  }
}

const canDelete = (m: AdminMedia) => auth.can('media.delete.any') || (auth.can('media.upload') && m.uploaded_by?.id === auth.user?.id)

/* Upload: the server checks the real file type and size; this only keeps the picker honest. */
const ACCEPT = 'image/jpeg,image/png,image/webp,application/pdf'
const input = ref<HTMLInputElement>()
const uploading = ref(false)
async function onFile(event: Event) {
  const el = event.target as HTMLInputElement
  const file = el.files?.[0]
  el.value = ''
  if (!file) return
  uploading.value = true
  try {
    await mediaApi.upload(file)
    toast.success('رُفع الملف.')
    filters.page = 1
    await reload()
  } catch (e) {
    toast.error(uploadError(e))
  } finally {
    uploading.value = false
  }
}
</script>

<template>
  <section>
    <PageHead title="الوسائط" description="الصور والملفات المرفوعة. الملف المستخدم في الموقع لا يُحذف من هنا؛ غيّره من قسمه أولًا.">
      <template v-if="auth.can('media.upload')">
        <input ref="input" type="file" :accept="ACCEPT" class="sr-only" tabindex="-1" aria-hidden="true" @change="onFile" />
        <button type="button" class="btn btn-primary min-w-32" :disabled="uploading" @click="input?.click()">
          <Upload /> {{ uploading ? 'يرفع…' : 'ارفع ملفًا' }}
        </button>
      </template>
    </PageHead>

    <div class="seg mb-4" role="group" aria-label="نوع الملفات">
      <button type="button" :aria-pressed="type === ''" @click="type = ''">الكل</button>
      <button type="button" :aria-pressed="type === 'image'" @click="type = 'image'">الصور</button>
      <button type="button" :aria-pressed="type === 'application'" @click="type = 'application'">ملفات PDF</button>
    </div>

    <p v-if="error" role="alert" class="card p-6 text-danger">تعذّر تحميل الملفات. {{ error.message }}</p>

    <ul v-else-if="loading && !data" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-busy="true">
      <li v-for="n in 8" :key="n" class="card overflow-hidden"><span class="skeleton block aspect-4/3" /><span class="skeleton m-4 block h-5" /></li>
    </ul>

    <template v-else-if="data">
      <div v-if="!data.data.length" class="card flex flex-col items-center gap-3 p-12 text-center text-ink-muted">
        <ImageOff :size="24" aria-hidden="true" />
        <p>لا ملفات{{ type ? ' من هذا النوع' : '' }} بعد.</p>
      </div>

      <ul v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" :aria-busy="loading">
        <li v-for="m in data.data" :key="m.id" class="card flex flex-col overflow-hidden">
          <a :href="m.url" target="_blank" rel="noopener" class="block aspect-4/3 bg-surface-2" :aria-label="`افتح ${m.original_name}`">
            <img v-if="isImage(m)" :src="m.url" :alt="m.alt_text ?? ''" loading="lazy" class="size-full object-cover" />
            <span v-else class="flex size-full flex-col items-center justify-center gap-2 text-ink-muted">
              <FileText :size="24" aria-hidden="true" /> <span class="text-xs font-semibold">PDF</span>
            </span>
          </a>
          <div class="flex flex-1 flex-col gap-1 p-4">
            <p class="truncate text-sm font-semibold" :title="m.original_name">{{ m.original_name }}</p>
            <p class="text-xs text-ink-muted">
              {{ size(m.size) }} ·
              <time :datetime="m.created_at" :title="fullDate(m.created_at)">{{ timeAgo(m.created_at) }}</time>
            </p>
            <p v-if="sections.loaded && inUse(m)"><span class="status status-success">مستخدم في الموقع</span></p>
            <div class="mt-auto flex items-center gap-1 pt-3">
              <a :href="m.url" target="_blank" rel="noopener" class="btn-icon" title="افتح" :aria-label="`افتح ${m.original_name}`"><ExternalLink /></a>
              <button type="button" class="btn-icon" title="انسخ الرابط" :aria-label="`انسخ رابط ${m.original_name}`" @click="copyLink(m)"><Copy /></button>
              <button
                v-if="canDelete(m)"
                type="button"
                class="btn-icon is-danger ms-auto"
                :disabled="!sections.loaded || inUse(m)"
                :title="inUse(m) ? 'مستخدم في الموقع؛ غيّره من قسمه أولًا' : 'احذف'"
                :aria-label="`احذف ${m.original_name}`"
                @click="remove(m)"
              >
                <Trash2 />
              </button>
            </div>
          </div>
        </li>
      </ul>
      <AdminPager :meta="data.meta" @change="setPage" />
    </template>
  </section>
</template>
