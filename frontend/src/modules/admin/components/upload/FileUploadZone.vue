<script setup lang="ts">
import { computed, ref, useId } from 'vue'
import { CircleAlert, FileText, FileUp, ImageIcon, ImageUp, TriangleAlert, X } from 'lucide-vue-next'
import type { UploadItem } from '../../composables/useUploads'
import { formatSize } from '../../lib/media'

/**
 * The CMS upload zone (user's reference: brand/references/leave/upload UI). A dashed area with a file icon,
 * one line that says what to drop, one «اختر ملفًا» button and the accepted types under it; dropping or
 * choosing emits `select`. Files being uploaded show under the area as rows: type icon, name, type chip,
 * size, what is happening now, a progress bar and a cancel button. Errors stay until dismissed.
 */
const props = withDefaults(
  defineProps<{
    kind: 'image' | 'pdf'
    accept: string
    title?: string
    hint?: string
    /** A caution line shown inside the zone (e.g. «لا ترفع وثيقة فيها أرقام هوية»). */
    warning?: string
    multiple?: boolean
    disabled?: boolean
    compact?: boolean
    /** Only the rows of files on their way (e.g. while replacing a picture that is already shown). */
    listOnly?: boolean
    items?: UploadItem[]
  }>(),
  { title: '', hint: '', warning: '', multiple: false, disabled: false, compact: false, listOnly: false, items: () => [] },
)
const emit = defineEmits<{ select: [files: File[]]; cancel: [id: number]; dismiss: [id: number] }>()

const input = ref<HTMLInputElement | null>(null)
const over = ref(false)
const hintId = useId()
let depth = 0

const heading = computed(
  () => props.title || (props.kind === 'pdf' ? 'اسحب ملف PDF وأفلته هنا' : props.multiple ? 'اسحب الصور وأفلتها هنا' : 'اسحب الصورة وأفلتها هنا'),
)
const ZoneIcon = computed(() => (props.kind === 'pdf' ? FileUp : ImageUp))

function choose() {
  if (!props.disabled) input.value?.click()
}
function picked(e: Event) {
  const el = e.target as HTMLInputElement
  const files = Array.from(el.files ?? [])
  el.value = ''
  if (files.length) emit('select', props.multiple ? files : files.slice(0, 1))
}
function enter(e: DragEvent) {
  if (props.disabled || !e.dataTransfer?.types.includes('Files')) return
  depth++
  over.value = true
}
function leave() {
  depth = Math.max(0, depth - 1)
  if (!depth) over.value = false
}
function drop(e: DragEvent) {
  depth = 0
  over.value = false
  if (props.disabled) return
  const files = Array.from(e.dataTransfer?.files ?? [])
  if (files.length) emit('select', props.multiple ? files : files.slice(0, 1))
}

const typeChip = (name: string) => (name.split('.').pop() ?? '').toUpperCase().slice(0, 4)
</script>

<template>
  <div>
    <div
      v-if="!listOnly"
      :class="[
        'flex flex-col items-center rounded-md border-2 border-dashed text-center transition-colors duration-(--duration) ease-brand',
        compact ? 'gap-2 px-4 py-6' : 'gap-3 px-6 py-10',
        over ? 'border-ink bg-surface' : 'border-line-strong bg-bg',
        disabled && 'opacity-45',
      ]"
      @dragenter.prevent="enter"
      @dragover.prevent
      @dragleave.prevent="leave"
      @drop.prevent="drop"
    >
      <component :is="ZoneIcon" :size="compact ? 24 : 32" :stroke-width="1.5" class="text-ink-muted" aria-hidden="true" />
      <p :class="['font-heading font-bold', compact ? 'text-sm' : 'text-md']">{{ over ? 'أفلت الملف الآن' : heading }}</p>
      <button
        type="button"
        class="btn btn-outline"
        :disabled="disabled"
        :aria-describedby="hint ? hintId : undefined"
        @click="choose"
      >
        {{ multiple ? 'اختر ملفات' : 'اختر ملفًا' }}
      </button>
      <p v-if="hint" :id="hintId" class="max-w-narrow text-sm text-ink-muted">{{ hint }}</p>
      <p v-if="warning" class="flex max-w-narrow items-start gap-2 text-start text-sm text-warning">
        <TriangleAlert :size="16" :stroke-width="1.5" class="mt-1 shrink-0" aria-hidden="true" />
        {{ warning }}
      </p>
      <input ref="input" type="file" class="hidden" :accept="accept" :multiple="multiple" tabindex="-1" @change="picked" />
    </div>

    <!-- Files on their way: one row each -->
    <ul v-if="items.length" :class="['space-y-2', listOnly ? 'mt-2' : 'mt-3']" aria-live="polite">
      <li v-for="item in items" :key="item.id" class="card flex items-center gap-3 p-3">
        <span class="grid size-10 shrink-0 place-items-center rounded-sm bg-bg text-ink-muted" aria-hidden="true">
          <FileText v-if="item.kind === 'pdf'" :size="20" :stroke-width="1.5" />
          <ImageIcon v-else :size="20" :stroke-width="1.5" />
        </span>
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-2">
            <span class="min-w-0 truncate text-sm font-semibold" dir="auto">{{ item.name }}</span>
            <span class="chip">{{ typeChip(item.name) }}</span>
            <span class="shrink-0 text-xs text-ink-muted">{{ formatSize(item.size) }}</span>
          </div>
          <p v-if="item.status === 'error'" class="field-error mt-1">
            <CircleAlert :size="16" :stroke-width="1.5" class="shrink-0" aria-hidden="true" />
            {{ item.error }}
          </p>
          <template v-else>
            <p class="text-xs text-ink-muted">{{ item.stage }}</p>
            <div
              class="mt-2 h-1 overflow-hidden rounded-full bg-line"
              role="progressbar"
              :aria-valuenow="Math.round(item.progress * 100)"
              aria-valuemin="0"
              aria-valuemax="100"
              :aria-label="`تقدم رفع ${item.name}`"
            >
              <div
                :class="['h-full', item.status === 'done' ? 'bg-success' : 'bg-navy']"
                :style="{ width: `${Math.round(item.progress * 100)}%` }"
              />
            </div>
          </template>
        </div>
        <button
          v-if="item.status === 'working'"
          type="button"
          class="btn-icon is-danger"
          :aria-label="`إلغاء رفع ${item.name}`"
          title="إلغاء الرفع"
          @click="emit('cancel', item.id)"
        >
          <X />
        </button>
        <button
          v-else-if="item.status === 'error'"
          type="button"
          class="btn-icon"
          :aria-label="`إخفاء رسالة ${item.name}`"
          title="إخفاء"
          @click="emit('dismiss', item.id)"
        >
          <X />
        </button>
      </li>
    </ul>
  </div>
</template>
