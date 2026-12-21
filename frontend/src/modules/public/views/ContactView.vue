<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { CircleAlert, Mail, MapPin, Phone } from 'lucide-vue-next'
import UiButton from '@/shared/components/ui/UiButton.vue'
import PageHero from '../components/PageHero.vue'
import { useContactForm } from '../composables/useContactForm'
import { requestTypes } from '../content/site'
import { useOrgContact } from '../composables/useOrgContact'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * Contact (reference 19-contact-73). Partnership, membership, volunteering and consultations come
 * here with ?type=..., which preselects the request type. The type is sent as the subject prefix,
 * so the existing contact API needs no change.
 */
const route = useRoute()
const { form, submit, sent, loading, error } = useContactForm()
const { email, phone, address } = useOrgContact()
const store = useSiteSections()
const c = computed(() => store.sections.contact)

type RequestType = (typeof requestTypes)[number]['value']
const isType = (v: unknown): v is RequestType => requestTypes.some((t) => t.value === v)
const type = ref<RequestType>(isType(route.query.type) ? route.query.type : 'general')
watch(
  () => route.query.type,
  (v) => {
    if (isType(v)) type.value = v
  },
)
const typeLabel = computed(() => requestTypes.find((t) => t.value === type.value)?.label ?? '')
const topic = ref('')

async function send() {
  form.subject = topic.value ? `${typeLabel.value}: ${topic.value}` : typeLabel.value
  await submit()
  if (sent.value) topic.value = ''
}

const input =
  'mt-2 w-full rounded-sm border bg-surface px-4 transition-colors duration-(--duration) hover:border-ink'
const fieldClass = (name: string) => [input, error.value?.field(name) ? 'border-2 border-danger' : 'border-line-strong']
</script>

<template>
  <PageHero :title="c.page_title" :lead="c.page_lead ?? undefined" v-bind="ed('contact', 'page_title')" />

  <section class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
    <form class="md:col-span-7" novalidate @submit.prevent="send">
      <div class="grid gap-6 sm:grid-cols-2">
        <div>
          <label for="c-type" class="block font-semibold">نوع الطلب</label>
          <select id="c-type" v-model="type" :class="[input, 'h-12 border-line-strong']">
            <option v-for="t in requestTypes" :key="t.value" :value="t.value">{{ t.label }}</option>
          </select>
        </div>
        <div>
          <label for="c-topic" class="block font-semibold">الموضوع <span class="font-normal text-ink-muted">(اختياري)</span></label>
          <input id="c-topic" v-model="topic" maxlength="150" :class="[input, 'h-12 border-line-strong']" />
        </div>
        <div>
          <label for="c-name" class="block font-semibold">الاسم</label>
          <input
            id="c-name"
            v-model="form.name"
            name="name"
            autocomplete="name"
            required
            maxlength="120"
            :aria-invalid="!!error?.field('name')"
            aria-describedby="c-name-error"
            :class="[fieldClass('name'), 'h-12']"
          />
          <p v-if="error?.field('name')" id="c-name-error" class="mt-2 flex items-center gap-2 text-sm text-danger">
            <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('name') }}
          </p>
        </div>
        <div>
          <label for="c-email" class="block font-semibold">البريد الإلكتروني</label>
          <input
            id="c-email"
            v-model="form.email"
            type="email"
            dir="ltr"
            name="email"
            autocomplete="email"
            required
            maxlength="255"
            :aria-invalid="!!error?.field('email')"
            aria-describedby="c-email-error"
            :class="[fieldClass('email'), 'h-12 text-end']"
          />
          <p v-if="error?.field('email')" id="c-email-error" class="mt-2 flex items-center gap-2 text-sm text-danger">
            <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('email') }}
          </p>
        </div>
        <div class="sm:col-span-2">
          <label for="c-message" class="block font-semibold">الرسالة</label>
          <textarea
            id="c-message"
            v-model="form.message"
            name="message"
            rows="6"
            required
            minlength="10"
            maxlength="5000"
            :aria-invalid="!!error?.field('message')"
            aria-describedby="c-message-error"
            :class="[fieldClass('message'), 'py-3']"
          />
          <p v-if="error?.field('message')" id="c-message-error" class="mt-2 flex items-center gap-2 text-sm text-danger">
            <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('message') }}
          </p>
        </div>
      </div>

      <!-- Honeypot: hidden from people and assistive tech, bots fill it. -->
      <input v-model="form.website" name="website" type="text" tabindex="-1" autocomplete="off" aria-hidden="true" hidden />

      <div class="mt-8 flex flex-wrap items-center gap-6">
        <UiButton type="submit" variant="secondary" size="lg" :disabled="loading" class="min-w-40">
          {{ loading ? 'جارٍ الإرسال...' : 'إرسال' }}
        </UiButton>
        <p v-if="sent" role="status" class="font-semibold text-success">تم استلام رسالتك، وسنعود إليك قريبًا.</p>
        <p v-else-if="error && error.kind !== 'validation'" role="alert" class="text-danger">{{ error.message }}</p>
      </div>
    </form>

    <aside class="md:col-span-4 md:col-start-9">
      <div class="rounded-md bg-surface-2 p-8">
        <h2 class="text-xl font-bold">بيانات التواصل</h2>
        <ul class="mt-6 space-y-4">
          <li v-if="phone" class="flex items-start gap-3">
            <Phone :size="20" :stroke-width="1.5" class="mt-1 shrink-0" aria-hidden="true" />
            <a :href="`tel:${phone.replace(/[^+0-9]/g, '')}`" dir="ltr" class="hover:underline">{{ phone }}</a>
          </li>
          <li class="flex items-start gap-3">
            <Mail :size="20" :stroke-width="1.5" class="mt-1 shrink-0" aria-hidden="true" />
            <a :href="`mailto:${email}`" dir="ltr" class="hover:underline">{{ email }}</a>
          </li>
          <li v-if="address" class="flex items-start gap-3">
            <MapPin :size="20" :stroke-width="1.5" class="mt-1 shrink-0" aria-hidden="true" />
            {{ address }}
          </li>
        </ul>
        <p v-if="c.reply_note" class="mt-8 border-t border-line pt-6 text-sm text-ink-muted" v-bind="ed('contact', 'reply_note')">
          {{ c.reply_note }}
        </p>
      </div>
    </aside>
  </section>
</template>
