<script setup lang="ts">
import { ref, useId } from 'vue'
import { ChevronDown, Trash2 } from 'lucide-vue-next'
import { assetUrl } from '@/modules/public/content/sections'
import { iconFor, siteIcons } from '@/shared/icons/registry'
import FileUploadZone from '../upload/FileUploadZone.vue'
import { useUploads } from '../../composables/useUploads'
import { ICON_ACCEPT } from '../../lib/media'
import { uploadImage } from '../../lib/uploadTasks'

/**
 * An icon: chosen from the site's icon set (Lucide), or an uploaded PNG / WebP with a transparent
 * background. SVG uploads are refused on purpose: an SVG can carry scripts.
 */
const name = defineModel<string | null>('name', { default: null })
const image = defineModel<string | null>('image', { default: null })
withDefaults(defineProps<{ id?: string; allowUpload?: boolean }>(), { id: undefined, allowUpload: true })

const open = ref(false)
const gridId = useId()
const uploads = useUploads()

function pick(n: string) {
  name.value = n
  image.value = null
  open.value = false
}
async function take(files: File[]) {
  const file = files[0]
  if (!file) return
  const path = await uploadImage(uploads, file, 'icon')
  if (path) image.value = path
}
const current = () => siteIcons.find((i) => i.name === name.value)
</script>

<template>
  <div class="space-y-3">
    <div class="flex items-center gap-3">
      <span class="grid size-12 shrink-0 place-items-center rounded-sm border border-line bg-bg text-ink" aria-hidden="true">
        <img v-if="image" :src="assetUrl(image)" alt="" class="size-6 object-contain" />
        <component :is="iconFor(name)" v-else :size="24" :stroke-width="1.5" />
      </span>
      <span class="min-w-0 flex-1 text-sm text-ink-muted">
        {{ image ? 'أيقونة مرفوعة' : (current()?.label ?? 'بدون أيقونة') }}
      </span>
      <button v-if="image" type="button" class="btn btn-danger-text btn-sm" @click="image = null"><Trash2 /> أزل المرفوعة</button>
      <button :id="id" type="button" class="btn btn-outline btn-sm" :aria-expanded="open" :aria-controls="gridId" @click="open = !open">
        اختر من المكتبة
        <ChevronDown :class="open && 'rotate-180'" />
      </button>
    </div>

    <div v-if="open" :id="gridId" class="rounded-md border border-line bg-bg p-3">
      <ul class="grid grid-cols-6 gap-1 sm:grid-cols-8" role="listbox" aria-label="أيقونات الموقع">
        <li v-for="icon in siteIcons" :key="icon.name">
          <button
            type="button"
            role="option"
            :aria-selected="!image && icon.name === name"
            :title="icon.label"
            :aria-label="icon.label"
            :class="[
              'grid aspect-square w-full place-items-center rounded-sm border transition-colors duration-(--duration) ease-brand',
              !image && icon.name === name ? 'border-ink bg-surface text-ink' : 'border-transparent text-ink-muted hover:bg-surface hover:text-ink',
            ]"
            @click="pick(icon.name)"
          >
            <component :is="icon.icon" :size="20" :stroke-width="1.5" aria-hidden="true" />
          </button>
        </li>
      </ul>
      <div v-if="allowUpload" class="mt-3 border-t border-line pt-3">
        <FileUploadZone
          kind="image"
          :accept="ICON_ACCEPT"
          compact
          title="أو ارفع أيقونة خاصة"
          hint="PNG أو WebP بخلفية شفافة، مربعة، 96 بكسل على الأقل. ملفات SVG غير مسموحة لحماية الموقع."
          :items="uploads.items.value"
          @select="take"
          @cancel="uploads.cancel"
          @dismiss="uploads.remove"
        />
      </div>
    </div>
  </div>
</template>
