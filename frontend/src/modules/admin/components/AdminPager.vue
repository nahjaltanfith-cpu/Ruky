<script setup lang="ts">
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'
import type { PaginationMeta } from '@/core/types/api'

/** «السابق / صفحة 2 من 5 / التالي» under a list; hidden when everything fits on one page. */
defineProps<{ meta: PaginationMeta }>()
defineEmits<{ change: [page: number] }>()
</script>

<template>
  <nav v-if="meta.last_page > 1" class="mt-4 flex items-center justify-between gap-3" aria-label="الصفحات">
    <button type="button" class="btn btn-outline btn-sm" :disabled="meta.current_page <= 1" @click="$emit('change', meta.current_page - 1)">
      <ChevronRight /> السابق
    </button>
    <span class="text-sm text-ink-muted tabular-nums">صفحة {{ meta.current_page }} من {{ meta.last_page }}</span>
    <button
      type="button"
      class="btn btn-outline btn-sm"
      :disabled="meta.current_page >= meta.last_page"
      @click="$emit('change', meta.current_page + 1)"
    >
      التالي <ChevronLeft />
    </button>
  </nav>
</template>
