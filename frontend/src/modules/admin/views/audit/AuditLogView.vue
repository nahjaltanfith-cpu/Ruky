<script setup lang="ts">
import PaginationBar from '@/shared/components/PaginationBar.vue'
import { auditLogsApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'

const { data, error, setPage } = useResourceList(auditLogsApi.list)
</script>

<template>
  <section>
    <h1>سجل العمليات</h1>
    <p v-if="error" role="alert">{{ error.message }}</p>
    <table v-else-if="data">
      <thead>
        <tr>
          <th>الوقت</th>
          <th>المستخدم</th>
          <th>العملية</th>
          <th>العنصر</th>
          <th>IP</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="log in data.data" :key="log.id">
          <td>{{ log.created_at }}</td>
          <td>{{ log.user?.name }}</td>
          <td>{{ log.action }}</td>
          <td>{{ log.subject_type }} #{{ log.subject_id }}</td>
          <td>{{ log.ip_address }}</td>
        </tr>
      </tbody>
    </table>
    <PaginationBar v-if="data" :meta="data.meta" @change="setPage" />
  </section>
</template>
