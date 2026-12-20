<script setup lang="ts">
import { Plus } from 'lucide-vue-next'

/** Accordion built on <details>: keyboard and screen-reader friendly without script. */
defineProps<{ items: { q: string; a: string }[] }>()
</script>

<template>
  <div class="divide-y divide-line border-y border-line">
    <details v-for="item in items" :key="item.q" class="group">
      <summary
        class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-semibold transition-colors duration-(--duration) hover:text-ink-muted [&::-webkit-details-marker]:hidden"
      >
        {{ item.q }}
        <Plus
          :size="20"
          :stroke-width="1.5"
          class="shrink-0 group-open:rotate-45"
          aria-hidden="true"
        />
      </summary>
      <p class="max-w-narrow pb-6 text-ink-muted">{{ item.a }}</p>
    </details>
  </div>
</template>
