<script setup lang="ts">
import { ref } from 'vue'
import { ArrowLeft, CircleAlert } from 'lucide-vue-next'
import BrandPattern from '@/shared/components/brand/BrandPattern.vue'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import UiButton from '@/shared/components/ui/UiButton.vue'

/**
 * Reference component for the Ruqi design system. Every new component matches its
 * structure, spacing rhythm and state handling. Route: /_design (not linked, noindex).
 */
const email = ref('ahmed@')
const emailError = 'اكتب البريد الإلكتروني كاملًا، مثل name@example.com'

const swatches = [
  { name: 'كحلي الليل', cls: 'bg-navy', note: '٪٤٥' },
  { name: 'عاجي', cls: 'bg-ivory border border-line', note: '٪٣٥' },
  { name: 'رملي', cls: 'bg-sand', note: '٪١٠' },
  { name: 'مرجاني (شرارة)', cls: 'bg-spark', note: 'للإبراز فقط' },
  { name: 'مرجاني للأزرار', cls: 'bg-accent', note: 'الإجراء الأساسي' },
  { name: 'نعناعي', cls: 'bg-mint', note: 'للمؤشرات فقط' },
]
</script>

<template>
  <div class="pb-24">
    <!-- Pattern band: the only patterned region in this viewport -->
    <section class="pattern theme-dark relative overflow-hidden">
      <div class="absolute inset-0">
        <BrandPattern :cols="40" :rows="9" :seed="3" />
      </div>
      <div class="relative mx-auto max-w-content px-6 py-24">
        <div class="max-w-narrow rounded-md bg-navy p-8 md:p-12">
          <p class="mb-4 text-sm font-semibold text-accent-text">المكوّن المرجعي</p>
          <h1 class="text-3xl font-extrabold md:text-5xl">نظام تصميم رُقي</h1>
          <p class="mt-6 text-lg text-ink-muted">
            الألوان والخطوط والأزرار والحقول كما يجب أن تظهر في كل صفحات الموقع.
          </p>
        </div>
      </div>
    </section>

    <div class="mx-auto max-w-content px-6">
      <!-- Logo + palette -->
      <section class="grid gap-12 py-24 md:grid-cols-12">
        <div class="md:col-span-4">
          <h2 class="text-2xl font-bold">الشعار والألوان</h2>
          <p class="mt-4 text-ink-muted">
            الكحلي للثقة، والعاجي خلفية الصفحة، والمرجاني شرارة نادرة. أزرار الإجراء الأساسي تستخدم
            درجة أغمق من المرجاني حتى يكون النص مقروءًا.
          </p>
          <BrandLogo class="mt-8 w-50" />
        </div>
        <ul class="grid grid-cols-2 gap-4 md:col-span-8 md:grid-cols-3">
          <li v-for="s in swatches" :key="s.name" class="rounded-md border border-line bg-surface p-3">
            <div :class="['h-20 rounded-sm', s.cls]" />
            <p class="mt-3 font-semibold">{{ s.name }}</p>
            <p class="text-sm text-ink-muted">{{ s.note }}</p>
          </li>
        </ul>
      </section>

      <!-- Type scale -->
      <section class="border-t border-line py-24">
        <p class="text-sm font-semibold text-accent-text">٠٢ · الخطوط</p>
        <p class="mt-4 font-heading text-4xl leading-tight font-extrabold md:text-5xl">
          كل مربع مهارة
        </p>
        <p class="mt-4 font-heading text-2xl font-bold">عنوان فرعي بخط Alexandria</p>
        <p class="mt-4 max-w-narrow text-lg text-ink-muted">
          نص الفقرات بخط IBM Plex Sans Arabic بحجم ١٨ وتباعد ١٫٨، واضح ومريح في الفقرات الطويلة وعلى
          الشاشات الصغيرة.
        </p>
      </section>

      <!-- Buttons + card + form -->
      <section class="grid gap-8 border-t border-line py-24 md:grid-cols-12">
        <div class="md:col-span-5">
          <h2 class="text-2xl font-bold">الأزرار</h2>
          <div class="mt-8 flex flex-wrap items-center gap-4">
            <UiButton size="lg">ادعم رُقي</UiButton>
            <UiButton variant="secondary">تعرّف على البرامج</UiButton>
            <UiButton variant="quiet">
              كل الأخبار
              <ArrowLeft :size="20" :stroke-width="1.5" />
            </UiButton>
            <UiButton disabled>غير متاح</UiButton>
          </div>

          <article class="mt-12 rounded-md border border-line bg-surface p-6 transition-colors duration-(--duration) hover:border-ink-muted">
            <p class="text-sm font-semibold text-accent-text">برنامج تدريبي</p>
            <h3 class="mt-2 text-xl font-bold">التدريب على رأس العمل</h3>
            <p class="mt-3 text-ink-muted">
              برنامج يهيّئ الخريجين للانتقال إلى سوق العمل بالشراكة مع جهات التوظيف.
            </p>
          </article>
        </div>

        <form class="rounded-md bg-surface-2 p-8 md:col-span-6 md:col-start-7" novalidate @submit.prevent>
          <h2 class="text-2xl font-bold">حقل مع خطأ</h2>
          <label for="ref-name" class="mt-8 block font-semibold">الاسم</label>
          <input
            id="ref-name"
            type="text"
            class="mt-2 h-12 w-full rounded-sm border border-line-strong bg-surface px-4 transition-colors duration-(--duration) hover:border-ink"
            placeholder="الاسم الكامل"
          />
          <label for="ref-email" class="mt-6 block font-semibold">البريد الإلكتروني</label>
          <input
            id="ref-email"
            v-model="email"
            type="email"
            dir="ltr"
            aria-invalid="true"
            aria-describedby="ref-email-error"
            class="mt-2 h-12 w-full rounded-sm border-2 border-danger bg-surface px-4 text-end"
          />
          <p id="ref-email-error" class="mt-2 flex items-center gap-2 text-sm text-danger">
            <CircleAlert :size="16" :stroke-width="1.5" />
            {{ emailError }}
          </p>
          <UiButton type="submit" variant="secondary" class="mt-8">إرسال</UiButton>
        </form>
      </section>
    </div>
  </div>
</template>
