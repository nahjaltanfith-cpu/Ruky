<script setup lang="ts">
import { ref } from 'vue'
import { ImagePlus, Trash2 } from 'lucide-vue-next'
import { assetUrl } from '@/modules/public/content/sections'
import FileUploadZone from '../upload/FileUploadZone.vue'
import { useUploads } from '../../composables/useUploads'
import { IMAGE_ACCEPT } from '../../lib/media'
import { uploadImage } from '../../lib/uploadTasks'

/** One picture: the current one with «استبدل» and «أزل», or the upload zone when there is none. */
const model = defineModel<string | null>({ default: null })
defineProps<{ id?: string; invalid?: boolean }>()

const uploads = useUploads()
const replaceInput = ref<HTMLInputElement | null>(null)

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
    <div v-if="model" class="overflow-hidden rounded-md border border-line bg-surface">
      <img :src="assetUrl(model)" alt="" class="aspect-video w-full bg-bg object-cover" />
      <div class="flex items-center gap-2 border-t border-line p-2">
        <button :id="id" type="button" class="btn btn-ghost btn-sm flex-1" :disabled="uploads.busy.value" @click="replaceInput?.click()">
          <ImagePlus /> استبدل الصورة
        </button>
        <button type="button" class="btn btn-danger-text btn-sm" @click="model = null"><Trash2 /> أزل</button>
        <input ref="replaceInput" type="file" class="hidden" :accept="IMAGE_ACCEPT" tabindex="-1" @change="replaced" />
      </div>
    </div>
    <!-- Empty: the upload zone. With a picture: only the progress of a replacement. -->
    <FileUploadZone
      kind="image"
      :accept="IMAGE_ACCEPT"
      :list-only="!!model"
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
