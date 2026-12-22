<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import UiSelect from '@/shared/components/ui/UiSelect.vue'
import { linkTargets } from '../../content/schemas'

/** A button's destination: a page of the site from the list, or another address (https:// only). */
const model = defineModel<string>({ default: '' })
const props = defineProps<{ id?: string; invalid?: boolean; describedby?: string }>()

const OTHER = '__other__'
const options = [...linkTargets, { value: OTHER, label: 'عنوان آخر (يبدأ بـ https://)' }]
const known = computed(() => linkTargets.some((t) => t.value === model.value))
const choice = ref(known.value || !model.value ? model.value : OTHER)
watch(model, (v) => {
  if (linkTargets.some((t) => t.value === v)) choice.value = v
})

function choose(v: string) {
  choice.value = v
  model.value = v === OTHER ? (known.value ? 'https://' : model.value) : v
}
</script>

<template>
  <div class="space-y-2">
    <UiSelect
      :id="props.id"
      :model-value="choice"
      :options="options"
      bordered
      rounded
      trigger-class="input"
      :aria-invalid="invalid"
      :aria-describedby="describedby"
      @update:model-value="choose"
    />
    <input
      v-if="choice === OTHER"
      v-model.trim="model"
      type="url"
      dir="ltr"
      class="input text-end"
      placeholder="https://"
      aria-label="العنوان الكامل"
      :aria-invalid="invalid"
    />
  </div>
</template>
