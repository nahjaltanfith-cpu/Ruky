<script setup lang="ts">
import { CircleAlert, CircleCheck, Info, X } from 'lucide-vue-next'
import { useToast } from '../composables/useToast'

const { toasts, dismiss } = useToast()
const icons = { success: CircleCheck, error: CircleAlert, info: Info }
const tones = { success: 'text-success', error: 'text-danger', info: 'text-ink-muted' }
</script>

<template>
  <Teleport to="body">
    <div class="adm pointer-events-none fixed inset-x-6 bottom-6 z-70 flex flex-col gap-2 sm:right-auto sm:w-80" aria-live="polite">
      <div
        v-for="t in toasts"
        :key="t.id"
        :role="t.tone === 'error' ? 'alert' : 'status'"
        class="card pointer-events-auto flex items-start gap-3 p-4 shadow-1"
      >
        <component :is="icons[t.tone]" :size="20" :stroke-width="1.5" :class="['shrink-0', tones[t.tone]]" aria-hidden="true" />
        <p class="min-w-0 flex-1 text-sm">{{ t.text }}</p>
        <button type="button" class="btn-icon -my-1" aria-label="إغلاق التنبيه" title="إغلاق" @click="dismiss(t.id)">
          <X />
        </button>
      </div>
    </div>
  </Teleport>
</template>
