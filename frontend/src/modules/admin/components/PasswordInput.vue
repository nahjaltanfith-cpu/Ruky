<script setup lang="ts">
import { ref } from 'vue'
import { Eye, EyeOff } from 'lucide-vue-next'

/**
 * A password field with an eye at its far (left) end that shows or hides what was typed.
 * Attributes (id, autocomplete, aria-*) go to the <input>.
 */
defineOptions({ inheritAttrs: false })
const model = defineModel<string>({ required: true })
const shown = ref(false)

/** Hides the text again, e.g. after the form is sent. */
defineExpose({ hide: () => (shown.value = false) })
</script>

<template>
  <div class="relative">
    <input v-bind="$attrs" v-model="model" :type="shown ? 'text' : 'password'" dir="ltr" class="input ps-10 text-end" />
    <button
      type="button"
      class="btn-icon absolute inset-y-0 inset-e-1 my-auto"
      :aria-label="shown ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'"
      :title="shown ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'"
      :aria-pressed="shown"
      @click="shown = !shown"
    >
      <EyeOff v-if="shown" aria-hidden="true" />
      <Eye v-else aria-hidden="true" />
    </button>
  </div>
</template>
