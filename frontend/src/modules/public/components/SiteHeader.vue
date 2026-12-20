<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { ArrowLeft, Mail, X } from 'lucide-vue-next'
import symbol from '@/assets/brand/symbol-reversed.svg'
import { nav, org } from '../content/site'

/**
 * Header (reference brand/references/0top/header/هيدر.png): one row with the lockup (official symbol +
 * name), the nav in the middle (active link in coral and bold), then the help e-mail.
 */
const open = ref(false)
const route = useRoute()
watch(
  () => route.fullPath,
  () => (open.value = false),
)
watch(open, (v) => document.documentElement.classList.toggle('overflow-hidden', v))

/** No mailto: link while the address is still a "[...]" placeholder. */
const mailHref = computed(() => (org.email.startsWith('[') ? undefined : `mailto:${org.email}`))

const linkClass =
  'py-2 font-medium text-ink hover:text-accent-text'
const activeClass = '!font-bold !text-accent-text'
</script>

<template>
  <header class="theme-dark sticky top-0 z-40 border-b border-line bg-bg">
    <a
      href="#main"
      class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded-sm focus:bg-surface focus:px-4 focus:py-2"
    >
      تخطَّ إلى المحتوى
    </a>

    <div class="mx-auto flex h-16 max-w-content items-center justify-between gap-8 px-6">
      <!-- Lockup -->
      <RouterLink :to="{ name: 'home' }" class="flex shrink-0 items-center gap-3" aria-label="الصفحة الرئيسية">
        <img :src="symbol" alt="" class="size-10" />
        <span class="font-heading text-xl font-extrabold text-ink">{{ org.short }}</span>
      </RouterLink>

      <!-- Nav -->
      <nav aria-label="القائمة الرئيسية" class="hidden xl:block">
        <ul class="flex items-center gap-8">
          <li v-for="item in nav" :key="item.label">
            <RouterLink
              :to="item.to"
              :class="linkClass"
              :active-class="item.to.name === 'home' ? '' : activeClass"
              :exact-active-class="activeClass"
              >{{ item.label }}</RouterLink
            >
          </li>
        </ul>
      </nav>

      <!-- Help + account -->
      <div class="flex items-center gap-6">
        <component
          :is="mailHref ? 'a' : 'div'"
          :href="mailHref"
          class="hidden items-center gap-3 md:flex"
        >
          <span dir="ltr" class="text-sm font-semibold text-ink">{{ org.email }}</span>
          <Mail :size="20" :stroke-width="1.5" class="shrink-0 text-ink" aria-hidden="true" />
        </component>

        <button
          type="button"
          class="inline-flex size-10 shrink-0 items-center justify-center text-ink transition-colors duration-(--duration) hover:text-accent-text active:translate-y-px xl:hidden"
          :aria-expanded="open"
          aria-controls="mobile-menu"
          @click="open = !open"
        >
          <X v-if="open" :size="20" :stroke-width="1.5" />
          <!-- Menu icon: three bars, long / short / long, no border; the short one is cut on the right -->
          <span v-else class="flex w-6 flex-col items-end gap-1.5" aria-hidden="true">
            <span class="h-0.5 w-6 bg-current" />
            <span class="h-0.5 w-4 bg-current" />
            <span class="h-0.5 w-6 bg-current" />
          </span>
          <span class="sr-only">{{ open ? 'إغلاق القائمة' : 'فتح القائمة' }}</span>
        </button>
      </div>
    </div>

    <!-- Mobile menu: full-height navy sheet under the header. Numbered large links (the active one gets a
         coral square, the brand unit), two secondary links, then the e-mail and a full-width support button. -->
    <Transition
      enter-active-class="transition-opacity duration-300 ease-brand"
      leave-active-class="transition-opacity duration-200 ease-brand"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0"
    >
      <div
        v-if="open"
        id="mobile-menu"
        class="fixed inset-x-0 top-16 bottom-0 z-40 flex flex-col overflow-y-auto border-t border-line bg-bg px-6 pt-4 pb-8 xl:hidden"
      >
        <nav aria-label="القائمة الرئيسية">
          <ul>
            <li v-for="(item, i) in nav" :key="item.label" class="border-b border-line">
              <RouterLink
                :to="item.to"
                class="group flex items-center gap-4 py-4"
                :active-class="item.to.name === 'home' ? '' : 'is-active'"
                exact-active-class="is-active"
              >
                <span class="w-6 font-heading text-sm text-ink-muted">{{ String(i + 1).padStart(2, '0') }}</span>
                <span
                  class="size-2 shrink-0 bg-spark opacity-0 transition-opacity duration-(--duration) group-[.is-active]:opacity-100"
                  aria-hidden="true"
                />
                <span
                  class="grow font-heading text-xl font-bold transition-colors duration-(--duration) group-hover:text-accent-text group-[.is-active]:text-accent-text"
                  >{{ item.label }}</span
                >
                <ArrowLeft
                  :size="20"
                  :stroke-width="1.5"
                  class="shrink-0 text-ink-muted transition-colors duration-(--duration) group-hover:text-accent-text"
                  aria-hidden="true"
                />
              </RouterLink>
            </li>
          </ul>
        </nav>

        <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold text-ink-muted">
          <RouterLink :to="{ name: 'board' }" class="py-2 hover:text-accent-text">مجلس الإدارة والفريق</RouterLink>
          <RouterLink :to="{ name: 'contact' }" class="py-2 hover:text-accent-text">تواصل معنا</RouterLink>
        </div>

        <!-- Bottom: e-mail, then the one primary action -->
        <div class="mt-auto pt-10">
          <component
            :is="mailHref ? 'a' : 'div'"
            :href="mailHref"
            class="mb-6 flex items-center justify-center gap-3 text-ink-muted"
          >
            <Mail :size="20" :stroke-width="1.5" class="shrink-0" aria-hidden="true" />
            <span dir="ltr" class="text-sm font-semibold">{{ org.email }}</span>
          </component>
          <!-- White button, full width; hover: coral fills from the center outward -->
          <RouterLink
            :to="{ name: 'donate' }"
            class="group relative flex h-14 w-full items-center justify-center overflow-hidden bg-white font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px"
          >
            <span class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
            <span class="relative">ادعم رُقي</span>
          </RouterLink>
        </div>
      </div>
    </Transition>
  </header>
</template>
