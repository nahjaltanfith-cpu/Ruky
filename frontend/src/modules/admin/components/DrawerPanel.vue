<script setup lang="ts">
import { nextTick, onBeforeUnmount, ref, useId, watch } from 'vue'
import { X } from 'lucide-vue-next'

/**
 * The editing drawer (sharah DESIGN §7): opens from the left (the end side in RTL), full screen on phones,
 * a fixed footer for the save bar. `close` is a request: the parent decides (it may ask about unsaved work).
 */
const props = withDefaults(defineProps<{ open: boolean; title: string; note?: string; wide?: boolean }>(), {
  note: '',
  wide: false,
})
const emit = defineEmits<{ close: [] }>()
const titleId = useId()
const panel = ref<HTMLElement | null>(null)
let opener: HTMLElement | null = null

function onKey(e: KeyboardEvent) {
  if (e.key === 'Escape') emit('close')
}

watch(
  () => props.open,
  async (open) => {
    document.documentElement.classList.toggle('overflow-hidden', open)
    if (open) {
      opener = document.activeElement as HTMLElement | null
      window.addEventListener('keydown', onKey)
      await nextTick()
      panel.value?.focus()
    } else {
      window.removeEventListener('keydown', onKey)
      opener?.focus()
    }
  },
)
onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKey)
  document.documentElement.classList.remove('overflow-hidden')
})
</script>

<template>
  <Teleport to="body">
    <div v-if="open" class="adm fixed inset-0 z-50 bg-navy/30" aria-hidden="true" @click="emit('close')" />
    <Transition
      enter-active-class="transition-transform duration-200 ease-brand"
      leave-active-class="transition-transform duration-150 ease-brand"
      enter-from-class="-translate-x-full"
      leave-to-class="-translate-x-full"
    >
      <section
        v-if="open"
        ref="panel"
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        :aria-labelledby="titleId"
        :class="[
          'adm fixed inset-y-0 left-0 z-50 flex w-full flex-col border-e border-line bg-surface shadow-1 outline-none',
          wide ? 'sm:max-w-3xl' : 'sm:max-w-xl',
        ]"
      >
        <header class="flex shrink-0 items-start gap-3 border-b border-line px-6 py-4">
          <div class="min-w-0 flex-1">
            <h2 :id="titleId" class="text-lg font-bold">{{ title }}</h2>
            <p v-if="note" class="mt-1 text-sm text-ink-muted">{{ note }}</p>
          </div>
          <button type="button" class="btn-icon" aria-label="إغلاق" title="إغلاق" @click="emit('close')"><X /></button>
        </header>
        <div class="min-h-0 flex-1 overflow-y-auto px-6 py-6">
          <slot />
        </div>
        <footer v-if="$slots.footer" class="flex shrink-0 flex-wrap items-center gap-2 border-t border-line bg-bg px-6 py-3">
          <slot name="footer" />
        </footer>
      </section>
    </Transition>
  </Teleport>
</template>
