<script setup lang="ts">
import { usePosts } from '../composables/usePublicContent'

const { data, loading } = usePosts({ page: 1 })
</script>

<template>
  <section>
    <p v-if="loading">...</p>
    <ul v-else-if="data">
      <li v-for="post in data.data" :key="post.slug">
        <RouterLink :to="{ name: 'post', params: { slug: post.slug } }">{{
          post.title
        }}</RouterLink>
      </li>
    </ul>
  </section>
</template>
