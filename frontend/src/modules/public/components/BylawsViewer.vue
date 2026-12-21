<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue'
import { Download, SquareArrowOutUpRight, X } from 'lucide-vue-next'
import { assetUrl, type SiteDocument } from '../content/sections'

/**
 * A document readable in the page (user request): every page of the PDF as an image (rendered when it
 * is uploaded in the dashboard) in a scrolling A4-shaped frame, with an "open" button on its top-right
 * corner that shows the whole document in a dialog. Images, not an embedded PDF, so it reads the same
 * on every phone. Pages load lazily.
 */
const props = defineProps<{ doc: SiteDocument; title: string }>()
const pages = computed(() => props.doc.pages.map(assetUrl))
const PAGES = computed(() => pages.value.length)
const href = computed(() => assetUrl(props.doc.href))

const open = ref(false)
const closeBtn = ref<HTMLButtonElement | null>(null)
let opener: HTMLElement | null = null

function show(e: MouseEvent) {
  opener = e.currentTarget as HTMLElement
  open.value = true
}
function hide() {
  open.value = false
}
function onKey(e: KeyboardEvent) {
  if (e.key === 'Escape') hide()
}

watch(open, async (v) => {
  document.documentElement.classList.toggle('overflow-hidden', v)
  if (v) {
    window.addEventListener('keydown', onKey)
    await nextTick()
    closeBtn.value?.focus()
  } else {
    window.removeEventListener('keydown', onKey)
    opener?.focus()
  }
})
onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKey)
  document.documentElement.classList.remove('overflow-hidden')
})
</script>

<template>
  <!-- Inline reader: A4-shaped frame, pages stacked with a sand gap, scrolls inside -->
  <div class="relative">
    <div
      class="aspect-5/7 overflow-y-auto border border-line bg-sand"
      tabindex="0"
      role="region"
      :aria-label="`${title}، مرّر لقراءة الصفحات`"
    >
      <div class="flex flex-col gap-2">
        <img
          v-for="(src, i) in pages"
          :key="src"
          :src="src"
          :alt="`${title}، الصفحة ${i + 1} من ${PAGES}`"
          width="1100"
          height="1557"
          :loading="i < 2 ? 'eager' : 'lazy'"
          class="block h-auto w-full bg-white"
        />
      </div>
    </div>

    <!-- Open in a dialog: square with an arrow out of its top-right corner, on the frame's top-right -->
    <button
      type="button"
      class="group absolute top-3 right-3 inline-flex size-11 cursor-pointer items-center justify-center overflow-hidden bg-navy text-white active:translate-y-px"
      :aria-label="`فتح ${title} كاملة`"
      @click="show"
    >
      <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
      <SquareArrowOutUpRight :size="20" :stroke-width="1.5" class="relative" aria-hidden="true" />
    </button>

  <!-- Dialog: navy veil, a bar (title, download, close) and the pages at reading size.
       Teleported to <body>; kept inside the root so the component has a single root element. -->
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-300 ease-brand"
      leave-active-class="transition-opacity duration-200 ease-brand"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0"
    >
      <div
        v-if="open"
        class="fixed inset-0 z-50 flex flex-col bg-navy/90"
        role="dialog"
        aria-modal="true"
        aria-labelledby="bylaws-dialog-title"
        @click.self="hide"
      >
        <div class="theme-dark border-b border-line">
          <div class="mx-auto flex h-16 max-w-content items-center justify-between gap-4 px-6">
            <h2 id="bylaws-dialog-title" class="font-heading text-lg font-bold">{{ title }}</h2>
            <div class="flex items-center gap-2">
              <a
                :href="href"
                download
                class="inline-flex h-10 cursor-pointer items-center gap-2 px-4 text-sm font-semibold transition-colors duration-(--duration) ease-brand hover:text-accent-text active:translate-y-px"
              >
                <Download :size="16" :stroke-width="1.5" aria-hidden="true" />
                تحميل
              </a>
              <button
                ref="closeBtn"
                type="button"
                class="inline-flex size-10 cursor-pointer items-center justify-center transition-colors duration-(--duration) ease-brand hover:text-accent-text active:translate-y-px"
                aria-label="إغلاق"
                @click="hide"
              >
                <X :size="20" :stroke-width="1.5" aria-hidden="true" />
              </button>
            </div>
          </div>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-6 md:py-10" @click.self="hide">
          <div class="mx-auto flex max-w-narrow flex-col gap-4">
            <img
              v-for="(src, i) in pages"
              :key="src"
              :src="src"
              :alt="`${title}، الصفحة ${i + 1} من ${PAGES}`"
              width="1100"
              height="1557"
              loading="lazy"
              class="block h-auto w-full bg-white"
            />
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
  </div>
</template>
