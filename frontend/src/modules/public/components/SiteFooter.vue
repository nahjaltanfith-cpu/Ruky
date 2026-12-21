<script setup lang="ts">
import { computed } from 'vue'
import { Facebook, Instagram, Linkedin, Twitter, Youtube } from 'lucide-vue-next'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import { org } from '../content/site'
import { useOrgContact } from '../composables/useOrgContact'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

const socialIcons = { x: Twitter, linkedin: Linkedin, instagram: Instagram, youtube: Youtube, facebook: Facebook }
const { phone, address, social } = useOrgContact()
const store = useSiteSections()

/** Footer (reference 20-footer-69): logo + statement, link columns, contact, legal row. */
const columns = [
  {
    title: 'الجمعية',
    links: [
      { label: 'من نحن', to: { name: 'about' } },
      { label: 'مجلس الإدارة والفريق', to: { name: 'board' } },
      { label: 'اللائحة الأساسية', to: { name: 'governance' } },
      { label: 'ملفات الحوكمة', to: { name: 'governance-files' } },
    ],
  },
  {
    title: 'ماذا نقدّم',
    links: [
      { label: 'البرامج التدريبية', to: { name: 'programs' } },
      { label: 'الاستشارات والخدمات', to: { name: 'services' } },
      { label: 'التطوع', to: { name: 'volunteer' } },
    ],
  },
  {
    title: 'شاركنا',
    links: [
      { label: 'ادعم رُقي', to: { name: 'donate' } },
      { label: 'شراكات التوظيف', to: { name: 'contact', query: { type: 'partnership' } } },
      { label: 'العضوية', to: { name: 'contact', query: { type: 'membership' } } },
      { label: 'تواصل معنا', to: { name: 'contact' } },
    ],
  },
]
const year = new Date().getFullYear()

/** Phone and address show once they are set in the dashboard (Settings); social icons likewise. */
const showContact = computed(() => !!(phone.value || address.value))

/** Copyright row: hidden at the user's request; set to true to show it again. */
const showLegal = false
</script>

<template>
  <footer class="bg-surface">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-12 md:grid-cols-12 md:py-16">
      <div class="md:col-span-4">
        <!-- The logo file carries its own safe space (~16% of its height on each side): pull it up so the
             visible mark lines up with the column headings, and keep the tagline close under it. -->
        <BrandLogo variant="color" class="-mt-4 w-40" />
        <p class="mt-2 max-w-sm font-bold text-black" v-bind="ed('identity', 'tagline')">{{ store.sections.identity.tagline }}</p>
        <address v-if="showContact" class="mt-6 space-y-1 text-sm text-ink-muted not-italic">
          <p v-if="address">{{ address }}</p>
          <p v-if="phone" dir="ltr" class="text-end">{{ phone }}</p>
        </address>
        <!-- Social: square icons, the site's center-out hover. An account without a link shows inactive. -->
        <ul v-if="social.length" class="mt-6 flex gap-2" aria-label="حسابات التواصل الاجتماعي">
          <li v-for="s in social" :key="s.href">
            <a
              :href="s.href || undefined"
              :aria-label="s.label"
              :title="s.label"
              target="_blank"
              rel="noopener"
              :class="[
                'group relative inline-flex size-10 items-center justify-center overflow-hidden border border-line text-ink-muted',
                s.href ? 'hover:text-white focus-visible:text-white active:translate-y-px' : 'cursor-not-allowed opacity-45',
              ]"
            >
              <span v-if="s.href" class="fill-center absolute inset-0 bg-accent" aria-hidden="true" />
              <component :is="socialIcons[s.network]" :size="20" :stroke-width="1.5" class="relative" aria-hidden="true" />
            </a>
          </li>
        </ul>
      </div>
      <nav
        v-for="col in columns"
        :key="col.title"
        :aria-label="col.title"
        class="md:col-span-2 md:first-of-type:col-start-7"
      >
        <h2 class="mb-4 text-md font-bold">{{ col.title }}</h2>
        <ul class="space-y-3">
          <li v-for="link in col.links" :key="link.label">
            <RouterLink
              :to="link.to"
              class="font-bold text-ink transition-colors duration-(--duration) hover:text-accent-text"
              >{{ link.label }}</RouterLink
            >
          </li>
        </ul>
      </nav>
    </div>
    <div v-if="showLegal" class="border-t border-line">
      <div
        class="mx-auto flex max-w-content flex-col gap-2 px-6 py-6 text-sm text-ink-muted md:flex-row md:items-center md:justify-between"
      >
        <p>&copy; {{ year }} {{ org.name }}. جميع الحقوق محفوظة.</p>
      </div>
    </div>
  </footer>
</template>
