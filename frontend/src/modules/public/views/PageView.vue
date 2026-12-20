<script setup lang="ts">
import SafeHtml from '@/shared/components/SafeHtml.vue'
import { usePageMeta } from '@/shared/composables/usePageMeta'
import { usePage } from '../composables/usePublicContent'
import NotFoundView from './NotFoundView.vue'

const props = defineProps<{ slug: string }>()
const { data: page, loading, error } = usePage(() => props.slug)
usePageMeta(() => page.value?.meta)
</script>

<template>
  <NotFoundView v-if="error?.kind === 'not_found'" />
  <p v-else-if="error" role="alert">{{ error.message }}</p>
  <p v-else-if="loading">...</p>
  <article v-else-if="page">
    <h1>{{ page.title }}</h1>
    <SafeHtml :html="page.content" />
  </article>
</template>
