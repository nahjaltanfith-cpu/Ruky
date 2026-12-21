<script setup lang="ts">
import { computed, ref } from 'vue'
import { ExternalLink, FileText, FileUp } from 'lucide-vue-next'
import { assetUrl, type SiteDocument } from '@/modules/public/content/sections'
import FileUploadZone from '../upload/FileUploadZone.vue'
import { useUploads } from '../../composables/useUploads'
import { formatSize, PDF_ACCEPT } from '../../lib/media'
import { uploadPdf } from '../../lib/uploadTasks'

/**
 * One PDF shown on the site page by page (the bylaws). Shows the document the site shows now: its first
 * page, the page count and an «open» link. «استبدل الملف» uploads a new PDF and turns its pages into
 * images in the browser; the site switches to it when the section is saved.
 */
const model = defineModel<SiteDocument>({ required: true })
defineProps<{ id?: string; invalid?: boolean }>()

const uploads = useUploads()
const input = ref<HTMLInputElement | null>(null)
const cover = computed(() => (model.value.pages[0] ? assetUrl(model.value.pages[0]) : ''))
/** Shipped files keep a readable name (ruqi-bylaws.pdf); uploads are stored under a random one. */
const name = computed(() => {
  const file = model.value.href.split('/').pop() ?? ''
  return /^[0-9a-f-]{36}\.pdf$/.test(file) ? 'ملف PDF مرفوع' : file
})

async function picked(e: Event) {
  const el = e.target as HTMLInputElement
  const file = el.files?.[0]
  el.value = ''
  if (!file) return
  const doc = await uploadPdf(uploads, file)
  if (doc) model.value = doc
}
</script>

<template>
  <div>
    <div :class="['flex gap-4 rounded-md border bg-surface p-3', invalid ? 'border-danger' : 'border-line']">
      <a :href="assetUrl(model.href)" target="_blank" rel="noopener" class="block w-24 shrink-0 border border-line bg-bg" aria-label="افتح الملف">
        <img v-if="cover" :src="cover" alt="" class="block h-auto w-full" />
        <span v-else class="flex aspect-5/7 items-center justify-center text-ink-muted"><FileText aria-hidden="true" /></span>
      </a>
      <div class="flex min-w-0 flex-1 flex-col gap-1">
        <p class="truncate text-sm font-semibold" dir="auto">{{ name }}</p>
        <p class="text-sm text-ink-muted">
          {{ model.pages.length }} {{ model.pages.length === 1 ? 'صفحة' : 'صفحات' }}
          <template v-if="model.size">· {{ formatSize(model.size) }}</template>
        </p>
        <div class="mt-auto flex flex-wrap gap-2 pt-2">
          <button :id="id" type="button" class="btn btn-outline btn-sm" :disabled="uploads.busy.value" @click="input?.click()">
            <FileUp /> استبدل الملف
          </button>
          <a :href="assetUrl(model.href)" target="_blank" rel="noopener" class="btn btn-ghost btn-sm"><ExternalLink /> افتح</a>
        </div>
        <input ref="input" type="file" class="hidden" :accept="PDF_ACCEPT" tabindex="-1" @change="picked" />
      </div>
    </div>
    <FileUploadZone kind="pdf" :accept="PDF_ACCEPT" list-only compact :items="uploads.items.value" @cancel="uploads.cancel" @dismiss="uploads.remove" />
  </div>
</template>
