<script setup lang="ts">
import PaginationBar from '@/shared/components/PaginationBar.vue'
import { usersApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'

const { filters, data, error, setPage } = useResourceList(usersApi.list, { search: '' })
</script>

<template>
  <section>
    <h1>المستخدمون</h1>
    <input v-model.lazy="filters.search" type="search" placeholder="بحث" />
    <p v-if="error" role="alert">{{ error.message }}</p>
    <table v-else-if="data">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>البريد</th>
          <th>الأدوار</th>
          <th>الحالة</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="u in data.data" :key="u.id">
          <td>{{ u.name }}</td>
          <td>{{ u.email }}</td>
          <td>{{ u.roles?.join('، ') }}</td>
          <td>{{ u.status }}</td>
        </tr>
      </tbody>
    </table>
    <PaginationBar v-if="data" :meta="data.meta" @change="setPage" />
  </section>
</template>
