<script setup lang="ts">
import { onMounted } from 'vue'
import { useAsync } from '@/core/utils/useAsync'
import { categoriesApi } from '../../api'

const { data, error, run } = useAsync(categoriesApi.all)
onMounted(run)
</script>

<template>
  <section>
    <h1>الأقسام</h1>
    <p v-if="error" role="alert">{{ error.message }}</p>
    <table v-else-if="data">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>الرابط</th>
          <th>المقالات</th>
          <th>مفعّل</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="c in data" :key="c.id">
          <td>{{ c.name }}</td>
          <td>{{ c.slug }}</td>
          <td>{{ c.posts_count }}</td>
          <td>{{ c.is_active ? '✓' : '—' }}</td>
        </tr>
      </tbody>
    </table>
  </section>
</template>
