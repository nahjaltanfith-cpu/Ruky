<script setup lang="ts">
/** Page header: the title, one line under it, and the screen's actions at the end of the row. */
defineProps<{ title: string; description?: string }>()
</script>

<template>
  <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="min-w-0 max-w-2xl">
      <h1 class="text-xl font-extrabold">{{ title }}</h1>
      <p v-if="description || $slots.description" class="mt-1 text-ink-muted">
        <slot name="description">{{ description }}</slot>
      </p>
    </div>
    <div v-if="$slots.default" class="flex flex-wrap items-center gap-2"><slot /></div>
  </div>
</template>
