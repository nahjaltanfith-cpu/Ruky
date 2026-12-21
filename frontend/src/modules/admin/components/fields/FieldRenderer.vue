<script setup lang="ts">
import { computed, useId } from 'vue'
import { CircleAlert } from 'lucide-vue-next'
import type { Field } from '../../content/schemas'
import type { Errors } from '../../content/validate'
import ImageField from './ImageField.vue'
import DocumentField from './DocumentField.vue'
import GalleryField from './GalleryField.vue'
import IconField from './IconField.vue'
import LinkField from './LinkField.vue'
import StringListField from './StringListField.vue'
import RepeaterField from './RepeaterField.vue'

/**
 * One field of a section draft. `container` is the object that holds the value (the section, or one item
 * of a list); the field writes into it directly, so the draft stays one reactive tree.
 * Label on top, hint under the field in muted text, the error in its place (sharah DESIGN §7).
 * `data-field-path` lets the visual editor scroll to the field a click on the site points to.
 */
const props = defineProps<{ field: Field; container: Record<string, unknown>; path: string; errors: Errors; focusPath?: string }>()

const id = useId()
const error = computed(() => props.errors[props.path])
const describedby = computed(() => (error.value ? `${id}-error` : props.field.hint ? `${id}-hint` : undefined))

const value = computed({
  get: () => props.container[props.field.key] as never,
  set: (v: unknown) => {
    // eslint-disable-next-line vue/no-mutating-props -- the draft is one reactive tree by design
    props.container[props.field.key] = v
  },
})
// What the site shows while an image field is empty (see ImageFallback in schemas.ts).
const fallback = computed(() =>
  (props.field.type === 'image' || props.field.type === 'gallery') && props.field.fallback
    ? { kind: props.field.fallback.kind, photos: props.field.fallback.photos(props.path) }
    : undefined,
)
const textLength = computed(() => (typeof value.value === 'string' ? (value.value as string).length : 0))
const max = computed(() => ('max' in props.field && (props.field.type === 'text' || props.field.type === 'textarea') ? props.field.max : 0))
const iconImage = computed({
  get: () => (props.field.type === 'icon' && props.field.imageKey ? ((props.container[props.field.imageKey] as string | null) ?? null) : null),
  set: (v: string | null) => {
    // eslint-disable-next-line vue/no-mutating-props -- see above
    if (props.field.type === 'icon' && props.field.imageKey) props.container[props.field.imageKey] = v
  },
})
</script>

<template>
  <div :data-field-path="path">
    <div class="flex items-baseline justify-between gap-3">
      <label :for="id" class="label">
        {{ field.label }}
        <span v-if="'optional' in field && field.optional" class="font-normal text-ink-muted">(اختياري)</span>
      </label>
      <span
        v-if="max"
        :class="['shrink-0 text-xs tabular-nums', textLength > max ? 'text-danger' : 'text-ink-muted']"
        aria-hidden="true"
      >
        {{ textLength }} / {{ max }}
      </span>
    </div>

    <input
      v-if="field.type === 'text'"
      :id="id"
      v-model="value"
      type="text"
      class="input"
      dir="auto"
      :aria-invalid="!!error"
      :aria-describedby="describedby"
    />
    <textarea
      v-else-if="field.type === 'textarea'"
      :id="id"
      v-model="value"
      class="input"
      dir="auto"
      :rows="field.rows ?? 3"
      :aria-invalid="!!error"
      :aria-describedby="describedby"
    />
    <ImageField v-else-if="field.type === 'image'" :id="id" v-model="value" :invalid="!!error" :fallback="fallback" />
    <DocumentField v-else-if="field.type === 'document'" :id="id" v-model="value" :invalid="!!error" />
    <GalleryField v-else-if="field.type === 'gallery'" v-model="value" :max="field.max" :label="field.label" :fallback="fallback" />
    <IconField
      v-else-if="field.type === 'icon'"
      :id="id"
      v-model:name="value"
      v-model:image="iconImage"
      :allow-upload="!!field.imageKey"
    />
    <LinkField v-else-if="field.type === 'link'" :id="id" v-model="value" :invalid="!!error" :describedby="describedby" />
    <StringListField
      v-else-if="field.type === 'strings'"
      v-model="value"
      :path="path"
      :errors="errors"
      :max="field.max"
      :item-max="field.itemMax"
      :add-label="field.addLabel"
      :item-label="field.itemLabel"
    />
    <RepeaterField v-else-if="field.type === 'items'" v-model="value" :field="field" :path="path" :errors="errors" :focus-path="focusPath" />

    <p v-if="error" :id="`${id}-error`" class="field-error">
      <CircleAlert :size="16" :stroke-width="1.5" class="shrink-0" aria-hidden="true" />
      {{ error }}
    </p>
    <p v-else-if="field.hint" :id="`${id}-hint`" class="hint">{{ field.hint }}</p>
  </div>
</template>
