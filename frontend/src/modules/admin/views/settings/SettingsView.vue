<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useAsync } from '@/core/utils/useAsync'
import { settingsApi } from '../../api'
import type { AdminSetting } from '../../types'

const items = ref<AdminSetting[]>([])
const loader = useAsync(settingsApi.all)
const saver = useAsync(settingsApi.update)

onMounted(async () => {
  items.value = (await loader.run()) ?? []
})

async function save(): Promise<void> {
  const saved = await saver.run(items.value.map(({ group, key, value }) => ({ group, key, value })))
  if (saved) items.value = saved
}
</script>

<template>
  <section>
    <h1>الإعدادات</h1>
    <p v-if="loader.error.value" role="alert">{{ loader.error.value.message }}</p>
    <form v-else novalidate @submit.prevent="save">
      <template v-for="item in items" :key="`${item.group}.${item.key}`">
        <label v-if="typeof item.value === 'string' || item.value === null">
          {{ item.group }} / {{ item.key }}
          <input v-model="item.value as string" />
        </label>
      </template>
      <p v-if="saver.error.value" role="alert">{{ saver.error.value.message }}</p>
      <button type="submit" :disabled="saver.loading.value">حفظ</button>
    </form>
  </section>
</template>
