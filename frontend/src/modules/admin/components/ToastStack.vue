<script setup lang="ts">
import { CircleAlert, CircleCheck, Info, X } from 'lucide-vue-next'
import { useToast } from '../composables/useToast'

const { toasts, dismiss } = useToast()
const icons = { success: CircleCheck, error: CircleAlert, info: Info }
// Dark toast (user request): icon colors that hold on navy (mint as an indicator, light coral for errors).
const tones = { success: 'text-mint', error: 'text-accent-text', info: 'text-ink-muted' }
</script>

<template>
  <Teleport to="body">
    <!-- Navy toasts on every screen; each one fades and rises in, and fades out, instead of popping. -->
    <TransitionGroup
      tag="div"
      class="adm pointer-events-none fixed inset-x-6 bottom-6 z-70 flex flex-col gap-2 bg-transparent sm:right-auto sm:w-80"
      aria-live="polite"
      enter-active-class="transition duration-300 ease-brand"
      enter-from-class="translate-y-3 opacity-0"
      leave-active-class="transition duration-200 ease-brand"
      leave-to-class="translate-y-1 opacity-0"
      move-class="transition-transform duration-300 ease-brand"
    >
      <div
        v-for="t in toasts"
        :key="t.id"
        :role="t.tone === 'error' ? 'alert' : 'status'"
        class="card theme-dark pointer-events-auto flex items-start gap-3 bg-navy p-4 shadow-1"
      >
        <component :is="icons[t.tone]" :size="20" :stroke-width="1.5" :class="['shrink-0', tones[t.tone]]" aria-hidden="true" />
        <p class="min-w-0 flex-1 text-sm">{{ t.text }}</p>
        <button type="button" class="btn-icon -my-1" aria-label="إغلاق التنبيه" title="إغلاق" @click="dismiss(t.id)">
          <X />
        </button>
      </div>
    </TransitionGroup>
  </Teleport>
</template>
