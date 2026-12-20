<script setup lang="ts">
import { computed } from 'vue'
import DOMPurify from 'dompurify'

/**
 * Renders rich text from the API. The server already cleans it with
 * HTMLPurifier; DOMPurify here is a second layer (defense in depth).
 * Never use v-html anywhere else.
 */
const props = defineProps<{ html: string | null }>()

const clean = computed(() =>
  props.html
    ? DOMPurify.sanitize(props.html, {
        USE_PROFILES: { html: true },
        FORBID_TAGS: ['style', 'iframe', 'form', 'input'],
        FORBID_ATTR: ['style'],
      })
    : '',
)
</script>

<template>
  <!-- eslint-disable-next-line vue/no-v-html -- sanitized above -->
  <div v-html="clean" />
</template>
