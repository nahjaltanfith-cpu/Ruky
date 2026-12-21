<script setup lang="ts">
import { computed, ref } from 'vue'
import { ImagePlus, RotateCcw, Trash2 } from 'lucide-vue-next'
import { assetUrl } from '@/modules/public/content/sections'
import FileUploadZone from '../upload/FileUploadZone.vue'
import { useUploads } from '../../composables/useUploads'
import { IMAGE_ACCEPT } from '../../lib/media'
import { uploadImage } from '../../lib/uploadTasks'

/**
 * One picture. Shows what the site shows: the uploaded picture, or, while none is uploaded, the site's
 * default or temporary photo (`fallback`), labelled as such. «استبدل» uploads a new one; removing an
 * uploaded picture brings the default back. With no picture and no fallback: the upload zone.
 */
const model = defineModel<string | null>({ default: null })
const props = defineProps<{ id?: string; invalid?: boolean; fallback?: { kind: 'default' | 'temp'; photos: string[] } }>()

const uploads = useUploads()
const replaceInput = ref<HTMLInputElement | null>(null)

const shown = computed(() => (model.value ? assetUrl(model.value) : props.fallback?.photos[0]))
const state = computed(() => (model.value ? 'own' : props.fallback?.kind === 'default' ? 'default' : 'temp'))

async function take(files: File[]) {
  const file = files[0]
  if (!file) return
  const path = await uploadImage(uploads, file)
  if (path) model.value = path
}
function replaced(e: Event) {
  const el = e.target as HTMLInputElement
  void take(Array.from(el.files ?? []))
  el.value = ''
}
</script>

<template>
  <div>
    <div v-if="shown" class="overflow-hidden rounded-md border border-line bg-surface">
      <div class="relative">
        <img :src="shown" alt="" class="aspect-video w-full bg-bg object-contain" />
        <span v-if="state !== 'own'" class="chip absolute top-2 right-2 bg-surface text-ink">
          {{ state === 'default' ? 'الصورة الحالية' : 'صورة مؤقتة' }}
        </span>
      </div>
      <p v-if="state !== 'own'" class="border-t border-line px-3 py-2 text-sm text-ink-muted">
        {{
          state === 'default'
            ? 'هذه الصورة الظاهرة على الموقع الآن. ارفع صورة لتستبدلها.'
            : 'صورة مؤقتة من مكتبة صور، تظهر على الموقع حتى ترفع صورة الجمعية.'
        }}
      </p>
      <div class="flex items-center gap-2 border-t border-line p-2">
        <button :id="id" type="button" class="btn btn-ghost btn-sm flex-1" :disabled="uploads.busy.value" @click="replaceInput?.click()">
          <ImagePlus /> {{ state === 'own' ? 'استبدل الصورة' : 'ارفع صورة بدلها' }}
        </button>
        <template v-if="state === 'own'">
          <button v-if="fallback" type="button" class="btn btn-ghost btn-sm" @click="model = null">
            <RotateCcw /> {{ fallback.kind === 'default' ? 'ارجع للصورة الأصلية' : 'أزلها' }}
          </button>
          <button v-else type="button" class="btn btn-danger-text btn-sm" @click="model = null"><Trash2 /> أزل</button>
        </template>
        <input ref="replaceInput" type="file" class="hidden" :accept="IMAGE_ACCEPT" tabindex="-1" @change="replaced" />
      </div>
    </div>
    <!-- No picture at all: the upload zone. Otherwise only the progress of an upload. -->
    <FileUploadZone
      kind="image"
      :accept="IMAGE_ACCEPT"
      :list-only="!!shown"
      compact
      hint="JPG أو PNG أو WebP. تُصغَّر الصور الكبيرة وتُحفظ بصيغة WebP تلقائيًا."
      :items="uploads.items.value"
      :class="invalid && 'rounded-md outline-2 outline-danger'"
      @select="take"
      @cancel="uploads.cancel"
      @dismiss="uploads.remove"
    />
  </div>
</template>
