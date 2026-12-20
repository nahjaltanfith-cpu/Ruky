<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Mail, X } from 'lucide-vue-next'
import symbol from '@/assets/brand/symbol-reversed.svg'
import UiButton from '@/shared/components/ui/UiButton.vue'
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

    <!-- Mobile sheet -->
    <div
      v-if="open"
      id="mobile-menu"
      class="fixed inset-x-0 top-16 bottom-0 z-40 overflow-y-auto border-t border-line bg-bg px-6 pb-12 xl:hidden"
    >
      <nav aria-label="القائمة الرئيسية">
        <ul class="divide-y divide-line">
          <li v-for="item in nav" :key="item.label">
            <RouterLink
              :to="item.to"
              class="block py-4 font-heading text-xl font-bold hover:text-accent-text"
              :active-class="item.to.name === 'home' ? '' : 'text-accent-text'"
              exact-active-class="text-accent-text"
              >{{ item.label }}</RouterLink
            >
          </li>
          <li>
            <RouterLink :to="{ name: 'board' }" class="block py-4 text-lg">مجلس الإدارة والفريق</RouterLink>
          </li>
          <li>
            <RouterLink :to="{ name: 'contact' }" class="block py-4 text-lg">تواصل معنا</RouterLink>
          </li>
        </ul>
      </nav>
      <UiButton :to="{ name: 'donate' }" size="lg" class="mt-8 w-full">ادعم رُقي</UiButton>
    </div>
  </header>
</template>
