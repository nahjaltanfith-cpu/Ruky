<script setup lang="ts">
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { usePosts } from '../composables/usePublicContent'

const route = useRoute()
const router = useRouter()

const params = computed(() => ({
  category: typeof route.query.category === 'string' ? route.query.category : undefined,
  page: Number(route.query.page) || 1,
}))
const { data, loading, error } = usePosts(params)

function goTo(page: number): void {
  router.push({ query: { ...route.query, page } })
}
</script>

<template>
  <section>
    <p v-if="loading">...</p>
    <p v-else-if="error" role="alert">{{ error.message }}</p>
    <template v-else-if="data">
      <article v-for="post in data.data" :key="post.slug">
        <h2>
          <RouterLink :to="{ name: 'post', params: { slug: post.slug } }">{{
            post.title
          }}</RouterLink>
        </h2>
        <p>{{ post.excerpt }}</p>
      </article>
      <nav v-if="data.meta.last_page > 1" aria-label="pagination">
        <button :disabled="data.meta.current_page <= 1" @click="goTo(data.meta.current_page - 1)">
          ‹
        </button>
        <span>{{ data.meta.current_page }} / {{ data.meta.last_page }}</span>
        <button
          :disabled="data.meta.current_page >= data.meta.last_page"
          @click="goTo(data.meta.current_page + 1)"
        >
          ›
        </button>
      </nav>
    </template>
  </section>
</template>
