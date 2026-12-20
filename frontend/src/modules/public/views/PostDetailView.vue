<script setup lang="ts">
import SafeHtml from '@/shared/components/SafeHtml.vue'
import { usePageMeta } from '@/shared/composables/usePageMeta'
import { usePost } from '../composables/usePublicContent'
import NotFoundView from './NotFoundView.vue'

const props = defineProps<{ slug: string }>()
const { data: post, loading, error } = usePost(() => props.slug)
usePageMeta(() => post.value?.meta)
</script>

<template>
  <NotFoundView v-if="error?.kind === 'not_found'" />
  <p v-else-if="error" role="alert">{{ error.message }}</p>
  <p v-else-if="loading">...</p>
  <article v-else-if="post">
    <h1>{{ post.title }}</h1>
    <img
      v-if="post.image"
      :src="post.image.url"
      :alt="post.image.alt ?? ''"
      :width="post.image.width ?? undefined"
      :height="post.image.height ?? undefined"
    />
    <SafeHtml :html="post.content ?? null" />
  </article>
</template>
