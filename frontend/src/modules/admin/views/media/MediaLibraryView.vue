<script setup lang="ts">
import PaginationBar from '@/shared/components/PaginationBar.vue'
import { useAsync } from '@/core/utils/useAsync'
import { mediaApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const { data, error, reload, setPage } = useResourceList(mediaApi.list)
const upload = useAsync(mediaApi.upload)

/** Client checks are for UX only; the server inspects the file's real type. */
const ACCEPT = 'image/jpeg,image/png,image/webp,image/gif,image/avif,application/pdf'
const MAX_BYTES = 5 * 1024 * 1024

async function onFile(event: Event): Promise<void> {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  input.value = ''
  if (!file || file.size > MAX_BYTES) return
  if (await upload.run(file)) await reload()
}
</script>

<template>
  <section>
    <h1>الوسائط</h1>
    <label v-if="auth.can('media.upload')">
      رفع ملف
      <input type="file" :accept="ACCEPT" :disabled="upload.loading.value" @change="onFile" />
    </label>
    <p v-if="upload.error.value" role="alert">
      {{ upload.error.value.field('file') ?? upload.error.value.message }}
    </p>
    <p v-if="error" role="alert">{{ error.message }}</p>
    <ul v-else-if="data">
      <li v-for="m in data.data" :key="m.id">
        <img
          v-if="m.mime_type.startsWith('image/')"
          :src="m.url"
          :alt="m.alt_text ?? ''"
          width="120"
          loading="lazy"
        />
        <span>{{ m.original_name }}</span>
      </li>
    </ul>
    <PaginationBar v-if="data" :meta="data.meta" @change="setPage" />
  </section>
</template>
