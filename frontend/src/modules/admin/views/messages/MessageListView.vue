<script setup lang="ts">
import PaginationBar from '@/shared/components/PaginationBar.vue'
import { messagesApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'

const { filters, data, error, setPage } = useResourceList(messagesApi.list, { unread: false })
</script>

<template>
  <section>
    <h1>رسائل التواصل</h1>
    <label><input v-model="filters.unread" type="checkbox" /> غير المقروءة فقط</label>
    <p v-if="error" role="alert">{{ error.message }}</p>
    <table v-else-if="data">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>البريد</th>
          <th>الموضوع</th>
          <th>التاريخ</th>
        </tr>
      </thead>
      <tbody>
        <!-- Text interpolation only: message bodies are never rendered as HTML. -->
        <tr v-for="m in data.data" :key="m.id">
          <td>{{ m.name }}</td>
          <td>{{ m.email }}</td>
          <td>{{ m.subject }}</td>
          <td>{{ m.created_at }}</td>
        </tr>
      </tbody>
    </table>
    <PaginationBar v-if="data" :meta="data.meta" @change="setPage" />
  </section>
</template>
