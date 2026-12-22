<script setup lang="ts">
import { computed, ref, useId, watch } from 'vue'
import { ArrowRight, CircleAlert, CircleCheck, Mail, MapPin, Phone } from 'lucide-vue-next'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import UiSelect from '@/shared/components/ui/UiSelect.vue'
import SiteImage from './SiteImage.vue'
import { useContactForm } from '../composables/useContactForm'
import { org, requestTypes } from '../content/site'
import { useOrgContact } from '../composables/useOrgContact'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * The contact card (user reference: split card, form on a dark panel beside a photo with a quote),
 * shared by the contact page and the support page (user request: the support form is the contact form,
 * about support). The form sits on the start side (right in RTL), the photo with the association's line
 * on the other. The request type is sent as the subject prefix, so the contact API needs no change.
 * Photo and quote are the contact page's (dashboard: contact.image / contact.quote) on both pages.
 */
type RequestType = (typeof requestTypes)[number]['value']
const props = withDefaults(
  defineProps<{
    title: string
    /** Replaces the default line ("write to us here or at <email>"). */
    lead?: string | null
    /** h1 on the contact page, h2 where the card is a section of another page. */
    headingTag?: 'h1' | 'h2'
    /** Preselected request type. */
    type?: RequestType
    /** Visual-editor tags for the title and the lead (from `ed()`). */
    titleAttrs?: Record<string, string>
    leadAttrs?: Record<string, string>
  }>(),
  { lead: null, headingTag: 'h2', type: 'general', titleAttrs: () => ({}), leadAttrs: () => ({}) },
)
/** The optional subject line; a parent can fill it (the support page puts the chosen way here). */
const topic = defineModel<string>('topic', { default: '' })

const uid = useId()
const { form, submit, sent, loading, error } = useContactForm()
const { email, phone, address } = useOrgContact()
const store = useSiteSections()
const c = computed(() => store.sections.contact)

const type = ref<RequestType>(props.type)
watch(
  () => props.type,
  (v) => (type.value = v),
)
const typeLabel = computed(() => requestTypes.find((t) => t.value === type.value)?.label ?? '')

async function send() {
  form.subject = topic.value ? `${typeLabel.value}: ${topic.value}` : typeLabel.value
  await submit()
  if (sent.value) topic.value = ''
}

// Filled fields on the navy card (surface = navy-2 inside theme-dark); the placeholder carries the label.
const input =
  'w-full border bg-surface px-5 font-medium text-ink placeholder:text-ink placeholder:opacity-100 transition-colors duration-(--duration) hover:border-line-strong'
const fieldClass = (name: string) => [input, error.value?.field(name) ? 'border-2 border-spark' : 'border-transparent']
</script>

<template>
  <!-- Mobile: the navy card fills the screen edge to edge, no outer space or corners (user request) -->
  <section class="mx-auto max-w-wide md:px-6 md:py-8">
    <div class="theme-dark grid gap-3 p-3 lg:grid-cols-2 lg:p-4">
      <!-- Form (the start side: right in RTL) -->
      <div class="flex flex-col justify-center px-3 py-8 sm:px-8 lg:px-12 lg:py-12">
        <!-- Mobile: no second logo under the header's, the card opens on the title (user request) -->
        <div class="hidden md:block">
          <BrandLogo variant="reversed" class="w-32" />
        </div>

        <component :is="headingTag" class="font-heading md:mt-10 text-3xl leading-tight font-extrabold md:text-4xl" v-bind="titleAttrs">
          {{ title }}
        </component>
        <p v-if="lead" class="mt-4 text-md text-ink-muted" v-bind="leadAttrs">{{ lead }}</p>
        <p v-else class="mt-4 text-md text-ink-muted">
          تفضّل بمراسلتنا عبر النموذج، أو مباشرة على
          <a :href="`mailto:${email}`" dir="ltr" class="font-semibold text-ink underline underline-offset-4 hover:text-accent-text">{{ email }}</a>
        </p>

        <form class="mt-10" novalidate @submit.prevent="send">
          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label :for="`${uid}-name`" class="sr-only">الاسم</label>
              <input
                :id="`${uid}-name`"
                v-model="form.name"
                name="name"
                autocomplete="name"
                required
                maxlength="120"
                placeholder="الاسم"
                :aria-invalid="!!error?.field('name')"
                :aria-describedby="`${uid}-name-error`"
                :class="[fieldClass('name'), 'h-14']"
              />
              <p v-if="error?.field('name')" :id="`${uid}-name-error`" class="mt-2 flex items-center gap-2 text-sm text-accent-text">
                <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('name') }}
              </p>
            </div>
            <div>
              <label :for="`${uid}-email`" class="sr-only">البريد الإلكتروني</label>
              <input
                :id="`${uid}-email`"
                v-model="form.email"
                type="email"
                name="email"
                autocomplete="email"
                required
                maxlength="255"
                placeholder="البريد الإلكتروني"
                :aria-invalid="!!error?.field('email')"
                :aria-describedby="`${uid}-email-error`"
                :class="[fieldClass('email'), 'h-14']"
              />
              <p v-if="error?.field('email')" :id="`${uid}-email-error`" class="mt-2 flex items-center gap-2 text-sm text-accent-text">
                <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('email') }}
              </p>
            </div>

            <div class="sm:col-span-2">
              <label :for="`${uid}-type`" class="sr-only">نوع الطلب</label>
              <UiSelect :id="`${uid}-type`" v-model="type" :options="requestTypes" trigger-class="h-14 bg-surface px-5" />
            </div>

            <div class="sm:col-span-2">
              <label :for="`${uid}-topic`" class="sr-only">الموضوع (اختياري)</label>
              <input
                :id="`${uid}-topic`"
                v-model="topic"
                maxlength="150"
                placeholder="الموضوع (اختياري)"
                :class="[input, 'h-14 border-transparent']"
              />
            </div>

            <div class="sm:col-span-2">
              <label :for="`${uid}-message`" class="sr-only">الرسالة</label>
              <textarea
                :id="`${uid}-message`"
                v-model="form.message"
                name="message"
                rows="4"
                required
                minlength="10"
                maxlength="5000"
                placeholder="الرسالة"
                :aria-invalid="!!error?.field('message')"
                :aria-describedby="`${uid}-message-error`"
                :class="[fieldClass('message'), 'resize-none py-4']"
              />
              <p v-if="error?.field('message')" :id="`${uid}-message-error`" class="mt-2 flex items-center gap-2 text-sm text-accent-text">
                <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('message') }}
              </p>
            </div>
          </div>

          <!-- Honeypot: hidden from people and assistive tech, bots fill it. -->
          <input v-model="form.website" name="website" type="text" tabindex="-1" autocomplete="off" aria-hidden="true" hidden />

          <p v-if="c.reply_note" class="mt-6 flex items-center gap-3 text-sm text-ink-muted" v-bind="ed('contact', 'reply_note')">
            <span class="size-3 shrink-0 bg-spark" aria-hidden="true" />{{ c.reply_note }}
          </p>

          <!-- The site's button on navy (same as the donate band): white, square; hover: coral fills from the center outward -->
          <button
            type="submit"
            :disabled="loading"
            class="group relative mt-8 flex h-14 w-full items-center justify-center gap-3 overflow-hidden bg-white px-8 font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px disabled:cursor-not-allowed disabled:opacity-45 disabled:hover:text-navy"
          >
            <span class="fill-center absolute inset-0 bg-accent group-disabled:hidden" aria-hidden="true" />
            <span class="relative">{{ loading ? 'جارٍ الإرسال...' : 'إرسال الرسالة' }}</span>
          </button>

          <p v-if="sent" role="status" class="mt-4 flex items-center gap-2 font-semibold">
            <CircleCheck :size="20" :stroke-width="1.5" class="text-spark" aria-hidden="true" />
            تم استلام رسالتك، وسنعود إليك قريبًا.
          </p>
          <p v-else-if="error && error.kind !== 'validation'" role="alert" class="mt-4 flex items-center gap-2 text-accent-text">
            <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.message }}
          </p>
        </form>

        <ul v-if="phone || address" class="mt-10 flex flex-wrap gap-x-8 gap-y-3 border-t border-line pt-6 text-sm text-ink-muted">
          <li v-if="phone" class="flex items-center gap-2">
            <Phone :size="16" :stroke-width="1.5" aria-hidden="true" />
            <a :href="`tel:${phone.replace(/[^+0-9]/g, '')}`" dir="ltr" class="hover:text-ink">{{ phone }}</a>
          </li>
          <li class="flex items-center gap-2">
            <Mail :size="16" :stroke-width="1.5" aria-hidden="true" />
            <a :href="`mailto:${email}`" dir="ltr" class="hover:text-ink">{{ email }}</a>
          </li>
          <li v-if="address" class="flex items-center gap-2">
            <MapPin :size="16" :stroke-width="1.5" aria-hidden="true" />{{ address }}
          </li>
        </ul>
      </div>

      <!-- Photo with the association's line (the other side) -->
      <div class="relative min-h-120 overflow-hidden lg:min-h-0">
        <!-- Photo and quote edited in the dashboard (contact.image / contact.quote) -->
        <SiteImage :src="c.image" bare kind="place" label="مكتب جمعية رُقي" class="absolute inset-0" v-bind="ed('contact', 'image')" />
        <div class="absolute inset-0 bg-overlay/45" aria-hidden="true" />

        <RouterLink
          :to="{ name: 'home' }"
          class="absolute start-5 top-5 inline-flex h-10 items-center gap-2 bg-navy px-4 text-sm font-medium text-ivory transition-colors duration-(--duration) hover:bg-navy-2 active:translate-y-px"
        >
          <ArrowRight :size="16" :stroke-width="1.5" aria-hidden="true" />
          الرئيسية
        </RouterLink>

        <figure class="absolute inset-x-0 bottom-0 px-8 pb-10 text-center text-ivory">
          <!-- The logo's squares in place of rating stars: three filled, one outlined, one coral diamond -->
          <div class="flex items-center justify-center gap-1.5" aria-hidden="true">
            <span class="size-3 bg-ivory" />
            <span class="size-3 bg-ivory" />
            <span class="size-3 bg-ivory" />
            <span class="size-3 border border-ivory" />
            <span class="ms-1 size-2.5 rotate-45 bg-spark" />
          </div>
          <blockquote class="mx-auto mt-6 max-w-md font-heading text-xl leading-snug font-bold lg:text-2xl">
            <span v-bind="ed('contact', 'quote')">«{{ c.quote }}»</span>
          </blockquote>
          <figcaption class="mt-4 text-md text-ivory/80">— {{ org.name }}</figcaption>
        </figure>
      </div>
    </div>
  </section>
</template>
