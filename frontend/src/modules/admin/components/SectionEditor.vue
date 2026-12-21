<script setup lang="ts">
import { nextTick, ref, watch } from 'vue'
import { blockFields, type Block } from '../content/schemas'
import type { Errors } from '../content/validate'
import FieldRenderer from './fields/FieldRenderer.vue'

/**
 * The fields of one block over a section draft. `focusPath` (from a click on the site in the visual editor)
 * opens the matching list item and scrolls to the field.
 */
const props = defineProps<{ block: Block; draft: Record<string, unknown>; errors: Errors; focusPath?: string }>()
const root = ref<HTMLElement | null>(null)

async function focus(path?: string) {
  if (!path) return
  await nextTick()
  await nextTick()
  // The deepest field the path reaches: "items.2.title", else "items.2", else "items".
  const parts = path.split('.')
  for (let n = parts.length; n > 0; n--) {
    const el = root.value?.querySelector<HTMLElement>(`[data-field-path="${parts.slice(0, n).join('.')}"]`)
    if (el) {
      el.scrollIntoView({ block: 'center', behavior: 'smooth' })
      el.querySelector<HTMLElement>('input, textarea, select, button')?.focus({ preventScroll: true })
      return
    }
  }
}
watch(() => props.focusPath, focus, { immediate: true })
</script>

<template>
  <div ref="root" class="space-y-6">
    <FieldRenderer
      v-for="f in blockFields(block)"
      :key="f.key"
      :field="f"
      :container="draft"
      :path="f.key"
      :errors="errors"
      :focus-path="focusPath"
    />
  </div>
</template>
