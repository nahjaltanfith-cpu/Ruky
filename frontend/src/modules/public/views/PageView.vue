<script setup lang="ts">
import SafeHtml from '@/shared/components/SafeHtml.vue'
import { usePageMeta } from '@/shared/composables/usePageMeta'
import { usePage } from '../composables/usePublicContent'
import PageHero from '../components/PageHero.vue'
import NotFoundView from './NotFoundView.vue'

const props = defineProps<{ slug: string }>()
const { data: page, loading, error } = usePage(() => props.slug)
usePageMeta(() => page.value?.meta)
</script>

<template>
  <NotFoundView v-if="error?.kind === 'not_found'" />
  <section v-else-if="error" class="mx-auto max-w-narrow px-6 py-24">
    <p role="alert" class="text-danger">{{ error.message }}</p>
  </section>
  <section v-else-if="loading" class="mx-auto max-w-narrow px-6 py-24" aria-busy="true">
    <div class="h-10 w-3/5 rounded-sm bg-surface-2" />
    <div class="mt-8 h-40 rounded-md bg-surface-2" />
  </section>
  <template v-else-if="page">
    <PageHero :title="page.title" :seed="131" />
    <article class="mx-auto max-w-narrow px-6 py-16 md:py-24">
      <SafeHtml :html="page.content" class="prose-ruqi" />
    </article>
  </template>
</template>
