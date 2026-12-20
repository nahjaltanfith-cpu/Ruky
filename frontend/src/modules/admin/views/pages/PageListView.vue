<script setup lang="ts">
import PaginationBar from '@/shared/components/PaginationBar.vue'
import { pagesApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'

const { filters, data, error, setPage } = useResourceList(pagesApi.list, { search: '' })
</script>

<template>
  <section>
    <h1>الصفحات</h1>
    <input v-model.lazy="filters.search" type="search" placeholder="بحث" />
    <p v-if="error" role="alert">{{ error.message }}</p>
    <table v-else-if="data">
      <thead>
        <tr>
          <th>العنوان</th>
          <th>الرابط</th>
          <th>الحالة</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="page in data.data" :key="page.id">
          <td>{{ page.title }}</td>
          <td>{{ page.slug }}</td>
          <td>{{ page.status }}</td>
        </tr>
      </tbody>
    </table>
    <PaginationBar v-if="data" :meta="data.meta" @change="setPage" />
  </section>
</template>
