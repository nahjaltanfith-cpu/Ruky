<script setup lang="ts">
import type { PaginationMeta } from '@/core/types/api'

defineProps<{ meta: PaginationMeta }>()
defineEmits<{ change: [page: number] }>()
</script>

<template>
  <nav v-if="meta.last_page > 1" aria-label="pagination">
    <button
      type="button"
      :disabled="meta.current_page <= 1"
      @click="$emit('change', meta.current_page - 1)"
    >
      ‹
    </button>
    <span>{{ meta.current_page }} / {{ meta.last_page }}</span>
    <button
      type="button"
      :disabled="meta.current_page >= meta.last_page"
      @click="$emit('change', meta.current_page + 1)"
    >
      ›
    </button>
  </nav>
</template>
