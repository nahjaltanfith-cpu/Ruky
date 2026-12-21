<script setup lang="ts">
import { useId } from 'vue'
import { Plus } from 'lucide-vue-next'

/**
 * Accordion built on <details>: keyboard and screen-reader friendly without script.
 * One open at a time (user request): every <details> in a list shares one `name`, so opening a
 * question closes the others (native exclusive accordion; older browsers simply allow several open).
 */
defineProps<{
  items: { q: string; a: string }[]
  /** Answers in pure white instead of muted text: for a dark section (user request, governance FAQ). */
  whiteAnswers?: boolean
}>()
const group = useId()
</script>

<template>
  <div class="divide-y divide-line border-y border-line">
    <details v-for="(item, i) in items" :key="i" :name="group" class="group">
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
      <p :class="['max-w-narrow pb-6', whiteAnswers ? 'text-white' : 'text-ink-muted']">{{ item.a }}</p>
    </details>
  </div>
</template>
