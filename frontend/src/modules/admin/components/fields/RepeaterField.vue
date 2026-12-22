<script setup lang="ts">
import { computed, nextTick, ref, toRaw, watch } from 'vue'
import { ArrowDown, ArrowUp, GripVertical, Pencil, Plus, Trash2 } from 'lucide-vue-next'
import { num } from '@/modules/public/content/sections'
import type { Field } from '../../content/schemas'
import type { Errors } from '../../content/validate'
import { useConfirm } from '../../composables/useConfirm'
import FieldRenderer from './FieldRenderer.vue'

/**
 * A list of records (values, goals, programs, services…): each item is a card with its automatic number
 * (01, 02 …), its title, move up / down (or drag), delete, and its fields when opened.
 * `fixed` lists (the five goals, the two paths) can be edited and reordered but not added to or deleted.
 */
type Item = Record<string, unknown>
const model = defineModel<Item[]>({ default: () => [] })
const props = defineProps<{ field: Extract<Field, { type: 'items' }>; path: string; errors: Errors; focusPath?: string }>()

const { confirm } = useConfirm()
const root = ref<HTMLElement | null>(null)
const dragFrom = ref<number | null>(null)

// Stable keys and open state follow the item itself, not its position (positions change on reorder).
const keys = new WeakMap<Item, number>()
let nextKey = 1
// Items inside the reactive draft are proxies: key by the raw object so both forms map to one key.
function keyOf(item: Item): number {
  const raw = toRaw(item)
  if (!keys.has(raw)) keys.set(raw, nextKey++)
  return keys.get(raw)!
}
const openKeys = ref(new Set<number>())
const isOpen = (item: Item) => !!props.field.alwaysOpen || openKeys.value.has(keyOf(item))
function toggle(item: Item, force?: boolean) {
  const next = new Set(openKeys.value)
  const k = keyOf(item)
  if (force ?? !next.has(k)) next.add(k)
  else next.delete(k)
  openKeys.value = next
}

const canAdd = computed(() => !props.field.fixed && model.value.length < props.field.max)
const canDelete = computed(() => !props.field.fixed && model.value.length > (props.field.min ?? 0))
const title = (item: Item) => String(item[props.field.titleKey] ?? '').trim() || `${props.field.singular} جديد`
const hasError = (i: number) => Object.keys(props.errors).some((p) => p.startsWith(`${props.path}.${i}.`))

function move(from: number, to: number) {
  if (to < 0 || to >= model.value.length || from === to) return
  const next = [...model.value]
  const [item] = next.splice(from, 1)
  next.splice(to, 0, item!)
  model.value = next
}
function drop(i: number) {
  if (dragFrom.value !== null) move(dragFrom.value, i)
  dragFrom.value = null
}
async function add() {
  const item = (props.field.blank?.() ?? {}) as Item
  model.value = [...model.value, item]
  toggle(item, true)
  await nextTick()
  root.value?.querySelector<HTMLElement>(':scope > ol > li:last-child :is(input, textarea)')?.focus()
}
async function remove(i: number) {
  const item = model.value[i]
  if (!item) return
  const ok = await confirm({
    title: `حذف «${title(item)}»؟`,
    message: `سيختفي من الموقع بعد الحفظ. يمكنك التراجع بإغلاق النافذة دون حفظ.`,
    confirmLabel: 'احذف',
    danger: true,
  })
  if (ok) model.value = model.value.filter((_, j) => j !== i)
}

// Open the item a click on the site (visual editor) points to, and every item with an error.
watch(
  () => props.focusPath,
  (p) => {
    const m = p?.match(new RegExp(`^${props.path.replace(/\./g, '\\.')}\\.(\\d+)`))
    const item = m ? model.value[Number(m[1])] : undefined
    if (item) toggle(item, true)
  },
  { immediate: true },
)
watch(
  () => props.errors,
  () => model.value.forEach((item, i) => hasError(i) && toggle(item, true)),
)
</script>

<template>
  <div ref="root">
    <ol class="space-y-3">
      <li
        v-for="(item, i) in model"
        :key="keyOf(item)"
        :data-field-path="`${path}.${i}`"
        :class="['rounded-md border bg-surface', hasError(i) ? 'border-danger' : dragFrom === i ? 'border-ink' : 'border-line']"
        @dragover.prevent
        @drop.prevent="drop(i)"
      >
        <div class="flex items-center gap-2 p-2">
          <span class="btn-icon cursor-grab" draggable="true" title="اسحب لتغيير الترتيب" aria-hidden="true" @dragstart="dragFrom = i" @dragend="dragFrom = null">
            <GripVertical />
          </span>
          <span class="num-badge" aria-hidden="true">{{ num(i) }}</span>
          <!-- Always-open lists: a plain title, nothing to toggle -->
          <p v-if="field.alwaysOpen" class="flex min-h-10 min-w-0 flex-1 items-center gap-2 px-1 font-semibold">
            <span class="truncate">{{ title(item) }}</span>
            <span v-if="hasError(i)" class="status status-warning shrink-0">يحتاج مراجعة</span>
          </p>
          <button
            v-else
            type="button"
            class="group flex min-h-10 min-w-0 flex-1 items-center gap-2 rounded-sm px-1 text-start font-semibold"
            :aria-expanded="isOpen(item)"
            @click="toggle(item)"
          >
            <span class="truncate">{{ title(item) }}</span>
            <span v-if="hasError(i)" class="status status-warning shrink-0">يحتاج مراجعة</span>
            <!-- Open/close control: a bare coral pencil (user request: reads as "open to edit", unlike a chevron) -->
            <Pencil
              :size="16"
              :stroke-width="1.5"
              class="ms-auto size-8 shrink-0 p-2 text-spark transition-colors duration-(--duration) ease-brand group-hover:text-accent-hover"
              aria-hidden="true"
            />
          </button>
          <button type="button" class="btn-icon" :disabled="i === 0" :aria-label="`انقل «${title(item)}» لأعلى`" title="لأعلى" @click="move(i, i - 1)">
            <ArrowUp />
          </button>
          <button
            type="button"
            class="btn-icon"
            :disabled="i === model.length - 1"
            :aria-label="`انقل «${title(item)}» لأسفل`"
            title="لأسفل"
            @click="move(i, i + 1)"
          >
            <ArrowDown />
          </button>
          <button
            v-if="canDelete"
            type="button"
            class="btn-icon is-danger"
            :aria-label="`احذف «${title(item)}»`"
            title="احذف"
            @click="remove(i)"
          >
            <Trash2 />
          </button>
        </div>
        <div v-if="isOpen(item)" class="space-y-5 border-t border-line p-4">
          <FieldRenderer
            v-for="f in field.fields"
            :key="f.key"
            :field="f"
            :container="item"
            :path="`${path}.${i}.${f.key}`"
            :errors="errors"
            :focus-path="focusPath"
          />
        </div>
      </li>
    </ol>
    <div v-if="!field.fixed" class="mt-3 flex items-center gap-3">
      <button
        v-if="canAdd"
        type="button"
        class="btn btn-sm flex-1 border-dashed border-line-strong text-ink-muted hover:border-ink hover:text-ink"
        @click="add"
      >
        <Plus /> أضف {{ field.singular }}
      </button>
      <span class="shrink-0 text-sm text-ink-muted">{{ model.length }} من {{ field.max }}</span>
    </div>
  </div>
</template>
