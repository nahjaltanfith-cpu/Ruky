<script setup lang="ts">
import { computed, ref } from 'vue'
import { ArrowLeft, ArrowRight, GripVertical, Trash2 } from 'lucide-vue-next'
import { assetUrl } from '@/modules/public/content/sections'
import FileUploadZone from '../upload/FileUploadZone.vue'
import { useUploads } from '../../composables/useUploads'
import { IMAGE_ACCEPT } from '../../lib/media'
import { uploadImage } from '../../lib/uploadTasks'

/**
 * Several pictures in order (a program's photos): thumbnails with their position, move earlier / later
 * (buttons or drag), remove; the upload zone stays until the limit is reached.
 * Places with no uploaded picture show the temporary photo the site puts there (`fallback`), marked
 * «مؤقتة», so the editor sees the same set of pictures as a visitor.
 */
const model = defineModel<string[]>({ default: () => [] })
const props = defineProps<{ max: number; label: string; fallback?: { kind: 'default' | 'temp'; photos: string[] } }>()

/** The site's photos for the places not filled yet, in order. */
const placeholders = computed(() => (props.fallback?.photos ?? []).slice(model.value.length, props.max))

const uploads = useUploads()
const dragFrom = ref<number | null>(null)

async function take(files: File[]) {
  const room = props.max - model.value.length
  for (const file of files.slice(0, Math.max(0, room))) {
    const path = await uploadImage(uploads, file)
    if (path && model.value.length < props.max) model.value = [...model.value, path]
  }
}
function move(from: number, to: number) {
  if (to < 0 || to >= model.value.length || from === to) return
  const next = [...model.value]
  const [item] = next.splice(from, 1)
  next.splice(to, 0, item!)
  model.value = next
}
function remove(i: number) {
  model.value = model.value.filter((_, j) => j !== i)
}
function drop(i: number) {
  if (dragFrom.value !== null) move(dragFrom.value, i)
  dragFrom.value = null
}
</script>

<template>
  <div>
    <ol v-if="model.length || placeholders.length" class="mb-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
      <li
        v-for="(src, i) in model"
        :key="src"
        :class="['overflow-hidden rounded-md border bg-surface', dragFrom === i ? 'border-ink' : 'border-line']"
        @dragover.prevent
        @drop.prevent="drop(i)"
      >
        <div class="relative">
          <img :src="assetUrl(src)" :alt="`${label}: الصورة ${i + 1}`" class="aspect-4/3 w-full bg-bg object-cover" />
          <span class="num-badge absolute top-2 right-2">{{ i + 1 }}</span>
        </div>
        <div class="flex items-center gap-1 border-t border-line p-1">
          <span
            class="btn-icon cursor-grab"
            draggable="true"
            title="اسحب لتغيير الترتيب"
            aria-hidden="true"
            @dragstart="dragFrom = i"
            @dragend="dragFrom = null"
          >
            <GripVertical />
          </span>
          <button type="button" class="btn-icon" :disabled="i === 0" :aria-label="`قدّم الصورة ${i + 1}`" title="قدّمها" @click="move(i, i - 1)">
            <ArrowRight />
          </button>
          <button
            type="button"
            class="btn-icon"
            :disabled="i === model.length - 1"
            :aria-label="`أخّر الصورة ${i + 1}`"
            title="أخّرها"
            @click="move(i, i + 1)"
          >
            <ArrowLeft />
          </button>
          <button type="button" class="btn-icon is-danger ms-auto" :aria-label="`احذف الصورة ${i + 1}`" title="احذف" @click="remove(i)">
            <Trash2 />
          </button>
        </div>
      </li>
      <li v-for="(src, j) in placeholders" :key="`temp-${j}`" class="overflow-hidden rounded-md border border-dashed border-line-strong bg-surface">
        <div class="relative">
          <img :src="src" alt="" class="aspect-4/3 w-full bg-bg object-cover" />
          <span class="num-badge absolute top-2 right-2">{{ model.length + j + 1 }}</span>
        </div>
        <p class="border-t border-line px-2 py-1.5 text-xs text-ink-muted">
          {{ fallback?.kind === 'default' ? 'الصورة الحالية' : 'صورة مؤقتة على الموقع' }}
        </p>
      </li>
    </ol>
    <p v-if="placeholders.length" class="hint mb-3 mt-0">
      الصور المؤقتة من مكتبة صور، وتظهر على الموقع حتى ترفع صور البرنامج؛ كل صورة ترفعها تحل محل واحدة منها بالترتيب.
    </p>
    <FileUploadZone
      kind="image"
      :accept="IMAGE_ACCEPT"
      :list-only="model.length >= max"
      multiple
      compact
      :title="model.length ? 'أضف صورًا أخرى' : ''"
      :hint="`${model.length} من ${max} صور. JPG أو PNG أو WebP، وتُحفظ بصيغة WebP تلقائيًا.`"
      :items="uploads.items.value"
      @select="take"
      @cancel="uploads.cancel"
      @dismiss="uploads.remove"
    />
    <p v-if="model.length >= max" class="hint">وصلت إلى الحد ({{ max }} صور). احذف صورة لإضافة غيرها.</p>
  </div>
</template>
