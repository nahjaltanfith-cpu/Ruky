<script setup lang="ts">
import { nextTick, ref } from 'vue'
import { ArrowDown, ArrowUp, CircleAlert, GripVertical, Plus, Trash2 } from 'lucide-vue-next'
import type { Errors } from '../../content/validate'

/** A list of short lines (checklist items, program points, keywords): edit, add, delete, reorder. */
const model = defineModel<string[]>({ default: () => [] })
const props = defineProps<{ path: string; errors: Errors; max: number; itemMax: number; addLabel: string; itemLabel: string }>()

const list = ref<HTMLElement | null>(null)
const dragFrom = ref<number | null>(null)

function set(i: number, v: string) {
  const next = [...model.value]
  next[i] = v
  model.value = next
}
function move(from: number, to: number) {
  if (to < 0 || to >= model.value.length || from === to) return
  const next = [...model.value]
  const [item] = next.splice(from, 1)
  next.splice(to, 0, item!)
  model.value = next
}
async function add() {
  model.value = [...model.value, '']
  await nextTick()
  list.value?.querySelector<HTMLInputElement>('li:last-child input')?.focus()
}
function remove(i: number) {
  model.value = model.value.filter((_, j) => j !== i)
}
function drop(i: number) {
  if (dragFrom.value !== null) move(dragFrom.value, i)
  dragFrom.value = null
}
const err = (i: number) => props.errors[`${props.path}.${i}`]
</script>

<template>
  <div>
    <ol ref="list" class="space-y-2">
      <li
        v-for="(item, i) in model"
        :key="i"
        :data-field-path="`${path}.${i}`"
        @dragover.prevent
        @drop.prevent="drop(i)"
      >
        <div class="flex items-center gap-1">
          <span class="btn-icon cursor-grab" draggable="true" title="اسحب لتغيير الترتيب" aria-hidden="true" @dragstart="dragFrom = i" @dragend="dragFrom = null">
            <GripVertical />
          </span>
          <input
            :value="item"
            class="input min-w-0 flex-1"
            :maxlength="itemMax"
            :aria-label="`${itemLabel} ${i + 1}`"
            :aria-invalid="!!err(i)"
            @input="set(i, ($event.target as HTMLInputElement).value)"
          />
          <button type="button" class="btn-icon" :disabled="i === 0" :aria-label="`انقل ${itemLabel} ${i + 1} لأعلى`" title="لأعلى" @click="move(i, i - 1)">
            <ArrowUp />
          </button>
          <button
            type="button"
            class="btn-icon"
            :disabled="i === model.length - 1"
            :aria-label="`انقل ${itemLabel} ${i + 1} لأسفل`"
            title="لأسفل"
            @click="move(i, i + 1)"
          >
            <ArrowDown />
          </button>
          <button type="button" class="btn-icon is-danger" :aria-label="`احذف ${itemLabel} ${i + 1}`" title="احذف" @click="remove(i)">
            <Trash2 />
          </button>
        </div>
        <p v-if="err(i)" class="field-error ms-9"><CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ err(i) }}</p>
      </li>
    </ol>
    <button
      v-if="model.length < max"
      type="button"
      class="btn btn-sm mt-2 w-full border-dashed border-line-strong text-ink-muted hover:border-ink hover:text-ink"
      @click="add"
    >
      <Plus /> {{ addLabel }}
    </button>
  </div>
</template>
