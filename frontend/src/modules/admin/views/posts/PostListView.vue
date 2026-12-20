<script setup lang="ts">
import PaginationBar from '@/shared/components/PaginationBar.vue'
import { postsApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const { filters, data, loading, error, reload, setPage } = useResourceList(postsApi.list, {
  search: '',
  status: '',
})

async function remove(id: number): Promise<void> {
  if (!confirm('حذف هذا المقال؟')) return
  await postsApi.remove(id)
  await reload()
}
</script>

<template>
  <section>
    <header>
      <h1>المقالات</h1>
      <RouterLink v-if="auth.can('posts.create')" :to="{ name: 'admin.posts.create' }"
        >مقال جديد</RouterLink
      >
    </header>

    <input v-model.lazy="filters.search" type="search" placeholder="بحث" />
    <select v-model="filters.status">
      <option value="">كل الحالات</option>
      <option value="draft">مسودة</option>
      <option value="published">منشور</option>
      <option value="archived">مؤرشف</option>
    </select>

    <p v-if="error" role="alert">{{ error.message }}</p>
    <table v-else-if="data" :aria-busy="loading">
      <thead>
        <tr>
          <th>العنوان</th>
          <th>القسم</th>
          <th>الحالة</th>
          <th>الكاتب</th>
          <th />
        </tr>
      </thead>
      <tbody>
        <tr v-for="post in data.data" :key="post.id">
          <td>
            <RouterLink :to="{ name: 'admin.posts.edit', params: { id: post.id } }">{{
              post.title
            }}</RouterLink>
          </td>
          <td>{{ post.category?.name }}</td>
          <td>{{ post.status }}</td>
          <td>{{ post.author?.name }}</td>
          <td><button type="button" @click="remove(post.id)">حذف</button></td>
        </tr>
      </tbody>
    </table>
    <PaginationBar v-if="data" :meta="data.meta" @change="setPage" />
  </section>
</template>
