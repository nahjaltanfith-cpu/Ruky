<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { CircleAlert, Mail, Phone } from 'lucide-vue-next'
import UiButton from '@/shared/components/ui/UiButton.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import { useContactForm } from '../composables/useContactForm'
import { useOrgContact } from '../composables/useOrgContact'
import { num } from '../content/sections'
import { ed } from '../editing/bridge'
import { useSiteSections } from '../stores/sections'

/**
 * Support page (user request): no bank transfer details. Visitors pick a way to support and leave
 * their details; the team calls them back. Sent through the existing contact API: the support way
 * goes in the subject, the phone number at the top of the message.
 */
const store = useSiteSections()
const d = computed(() => store.sections.donate)
const { form, submit, sent, loading, error } = useContactForm()
const { email: orgEmail, phone: orgPhone } = useOrgContact()

const way = ref<string>(d.value.ways[0]?.title ?? '')
// The saved ways arrive after the first paint: keep the choice valid.
watch(
  () => d.value.ways.map((w) => w.title),
  (titles) => {
    if (!titles.includes(way.value)) way.value = titles[0] ?? ''
  },
)
const phone = ref('')

/** A support tile preselects its way in the form and moves to it. */
function pick(title: string) {
  way.value = title
  document.getElementById('support-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}

async function send() {
  const body = form.message
  form.subject = `الدعم والتبرع: ${way.value}`
  if (phone.value.trim()) form.message = `رقم الجوال: ${phone.value.trim()}\n\n${body}`
  await submit()
  if (sent.value) phone.value = ''
  else form.message = body
}

const input =
  'mt-2 w-full rounded-sm border bg-surface px-4 transition-colors duration-(--duration) hover:border-ink'
const fieldClass = (name: string) => [input, error.value?.field(name) ? 'border-2 border-danger' : 'border-line-strong']
</script>

<template>
  <PageHero :title="d.page_title" :lead="d.page_lead ?? undefined" v-bind="ed('donate', 'page_title')" />

  <!-- Ways to support: each tile preselects its way in the form below -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <div v-bind="ed('donate', 'ways_title')">
      <SectionHeading eyebrow="طرق الدعم" :title="d.ways_title" />
    </div>
    <ol class="mt-12 grid gap-6 md:grid-cols-3" v-bind="ed('donate', 'ways')">
      <li v-for="(w, i) in d.ways" :key="i">
        <button
          type="button"
          :class="[
            'group block h-full w-full border-t-2 pt-6 text-start transition-colors duration-(--duration) ease-brand active:translate-y-px',
            way === w.title ? 'border-accent' : 'border-ink hover:border-ink-muted',
          ]"
          :aria-pressed="way === w.title"
          @click="pick(w.title)"
        >
          <span class="font-heading text-2xl font-extrabold text-accent-text">{{ num(i) }}</span>
          <span class="mt-2 block text-xl font-bold">{{ w.title }}</span>
          <span class="mt-2 block text-ink-muted">{{ w.text }}</span>
        </button>
      </li>
    </ol>
  </section>

  <!-- Contact form: the team calls back to arrange the support -->
  <section id="support-form" class="scroll-mt-32 bg-surface-2">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="md:col-span-4">
        <div v-bind="ed('donate', 'form_title')">
          <SectionHeading :title="d.form_title" :lead="d.form_lead ?? undefined" />
        </div>
        <ul class="mt-8 space-y-4 border-t border-line pt-8">
          <li v-if="orgPhone" class="flex items-start gap-3">
            <Phone :size="20" :stroke-width="1.5" class="mt-1 shrink-0" aria-hidden="true" />
            <a :href="`tel:${orgPhone.replace(/[^+0-9]/g, '')}`" dir="ltr" class="hover:underline">{{ orgPhone }}</a>
          </li>
          <li class="flex items-start gap-3">
            <Mail :size="20" :stroke-width="1.5" class="mt-1 shrink-0" aria-hidden="true" />
            <a :href="`mailto:${orgEmail}`" dir="ltr" class="hover:underline">{{ orgEmail }}</a>
          </li>
        </ul>
      </div>

      <form class="bg-surface p-6 md:col-span-7 md:col-start-6 md:p-10" novalidate @submit.prevent="send">
        <div class="grid gap-6 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <label for="d-way" class="block font-semibold">طريقة الدعم</label>
            <select id="d-way" v-model="way" :class="[input, 'h-12 border-line-strong']">
              <option v-for="(w, i) in d.ways" :key="i" :value="w.title">{{ w.title }}</option>
            </select>
          </div>
          <div>
            <label for="d-name" class="block font-semibold">الاسم</label>
            <input
              id="d-name"
              v-model="form.name"
              name="name"
              autocomplete="name"
              required
              maxlength="120"
              :aria-invalid="!!error?.field('name')"
              aria-describedby="d-name-error"
              :class="[fieldClass('name'), 'h-12']"
            />
            <p v-if="error?.field('name')" id="d-name-error" class="mt-2 flex items-center gap-2 text-sm text-danger">
              <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('name') }}
            </p>
          </div>
          <div>
            <label for="d-phone" class="block font-semibold">رقم الجوال <span class="font-normal text-ink-muted">(لنتصل بك)</span></label>
            <input
              id="d-phone"
              v-model="phone"
              type="tel"
              dir="ltr"
              name="phone"
              autocomplete="tel"
              maxlength="20"
              :class="[input, 'h-12 border-line-strong text-end']"
            />
          </div>
          <div class="sm:col-span-2">
            <label for="d-email" class="block font-semibold">البريد الإلكتروني</label>
            <input
              id="d-email"
              v-model="form.email"
              type="email"
              dir="ltr"
              name="email"
              autocomplete="email"
              required
              maxlength="255"
              :aria-invalid="!!error?.field('email')"
              aria-describedby="d-email-error"
              :class="[fieldClass('email'), 'h-12 text-end']"
            />
            <p v-if="error?.field('email')" id="d-email-error" class="mt-2 flex items-center gap-2 text-sm text-danger">
              <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('email') }}
            </p>
          </div>
          <div class="sm:col-span-2">
            <label for="d-message" class="block font-semibold">رسالتك</label>
            <textarea
              id="d-message"
              v-model="form.message"
              name="message"
              rows="5"
              required
              minlength="10"
              maxlength="5000"
              placeholder="مثال: أرغب في تمويل مقاعد تدريبية، أو أود معرفة المزيد عن رعاية برنامج."
              :aria-invalid="!!error?.field('message')"
              aria-describedby="d-message-error"
              :class="[fieldClass('message'), 'py-3']"
            />
            <p v-if="error?.field('message')" id="d-message-error" class="mt-2 flex items-center gap-2 text-sm text-danger">
              <CircleAlert :size="16" :stroke-width="1.5" aria-hidden="true" />{{ error.field('message') }}
            </p>
          </div>
        </div>

        <!-- Honeypot: hidden from people and assistive tech, bots fill it. -->
        <input v-model="form.website" name="website" type="text" tabindex="-1" autocomplete="off" aria-hidden="true" hidden />

        <div class="mt-8 flex flex-wrap items-center gap-6">
          <UiButton type="submit" size="lg" :disabled="loading" class="min-w-40">
            {{ loading ? 'جارٍ الإرسال...' : 'أرسل طلب الدعم' }}
          </UiButton>
          <p v-if="sent" role="status" class="font-semibold text-success">وصلنا طلبك، وسيتواصل معك فريق الجمعية قريبًا.</p>
          <p v-else-if="error && error.kind !== 'validation'" role="alert" class="text-danger">{{ error.message }}</p>
        </div>
      </form>
    </div>
  </section>
</template>
