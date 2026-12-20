<script setup lang="ts">
import { ref } from 'vue'
import { Check, Copy } from 'lucide-vue-next'
import UiButton from '@/shared/components/ui/UiButton.vue'
import PageHero from '../components/PageHero.vue'
import SectionHeading from '../components/SectionHeading.vue'
import { bank, supportWays } from '../content/site'

const num = (i: number) => String(i + 1).padStart(2, '0')
const copied = ref(false)
async function copyIban() {
  try {
    await navigator.clipboard.writeText(bank.iban)
    copied.value = true
    setTimeout(() => (copied.value = false), 2000)
  } catch {
    copied.value = false
  }
}
</script>

<template>
  <PageHero
    title="ادعم رُقي"
    lead="دعمك يموّل برامج تدريب وتأهيل للكفاءات الوطنية. نُعلن أوجه الصرف في تقريرنا السنوي."
    :seed="91"
  />

  <!-- Ways to support: numbered tiles of unequal role -->
  <section class="mx-auto max-w-content px-6 py-16 md:py-24">
    <SectionHeading eyebrow="طرق الدعم" title="اختر الطريقة التي تناسبك" />
    <ol class="mt-12 grid gap-6 md:grid-cols-3">
      <li v-for="(w, i) in supportWays" :key="w.title" class="border-t-2 border-ink pt-6">
        <span class="font-heading text-2xl font-extrabold text-accent-text">{{ num(i) }}</span>
        <h3 class="mt-2 text-xl font-bold">{{ w.title }}</h3>
        <p class="mt-2 text-ink-muted">{{ w.text }}</p>
      </li>
    </ol>
  </section>

  <!-- Bank transfer + contact -->
  <section class="bg-surface-2">
    <div class="mx-auto grid max-w-content gap-12 px-6 py-16 md:grid-cols-12 md:py-24">
      <div class="rounded-md bg-surface p-8 md:col-span-7">
        <h2 class="text-2xl font-bold">التحويل البنكي</h2>
        <dl class="mt-8 divide-y divide-line border-y border-line">
          <div class="grid gap-1 py-4 sm:grid-cols-3">
            <dt class="text-ink-muted">البنك</dt>
            <dd class="font-semibold sm:col-span-2">{{ bank.bankName }}</dd>
          </div>
          <div class="grid gap-1 py-4 sm:grid-cols-3">
            <dt class="text-ink-muted">اسم الحساب</dt>
            <dd class="font-semibold sm:col-span-2">{{ bank.accountName }}</dd>
          </div>
          <div class="grid gap-1 py-4 sm:grid-cols-3 sm:items-center">
            <dt class="text-ink-muted">رقم الآيبان</dt>
            <dd class="flex items-center justify-between gap-4 sm:col-span-2">
              <span dir="ltr" class="font-semibold">{{ bank.iban }}</span>
              <button
                type="button"
                class="inline-flex h-10 items-center gap-2 rounded-sm border border-line-strong px-3 text-sm transition-colors duration-(--duration) hover:bg-surface-2"
                @click="copyIban"
              >
                <Check v-if="copied" :size="16" :stroke-width="1.5" aria-hidden="true" />
                <Copy v-else :size="16" :stroke-width="1.5" aria-hidden="true" />
                {{ copied ? 'تم النسخ' : 'نسخ' }}
              </button>
            </dd>
          </div>
        </dl>
        <p class="mt-6 text-sm text-ink-muted">بعد التحويل، أرسل لنا صورة الإيصال لنصدر لك سند الاستلام.</p>
      </div>
      <div class="md:col-span-4 md:col-start-9">
        <SectionHeading
          title="دعم مؤسسي أو رعاية برنامج؟"
          lead="تواصل معنا لنصمم معك شراكة واضحة الأهداف وتقارير الأثر."
        />
        <UiButton :to="{ name: 'contact', query: { type: 'support' } }" size="lg" class="mt-8">
          تواصل لترتيب الدعم
        </UiButton>
      </div>
    </div>
  </section>
</template>
