<script setup lang="ts">
import UiSelect from '@/shared/components/ui/UiSelect.vue'
import { computed, onMounted, reactive, ref } from 'vue'
import { CircleAlert, Facebook, Instagram, Linkedin, Plus, Trash2, Twitter, Youtube } from 'lucide-vue-next'
import { onBeforeRouteLeave } from 'vue-router'
import { ApiError } from '@/core/api/errors'
import { settingsApi } from '../../api'
import { useToast } from '../../composables/useToast'
import { useConfirm } from '../../composables/useConfirm'
import PageHead from '../../components/PageHead.vue'
import type { AdminSetting } from '../../types'

/**
 * The settings the site really uses: contact details (site header, contact and donate pages, footer)
 * and the social accounts (footer icons). Other stored settings are kept as they are.
 * The server checks every value again; social links must be https://.
 */
type Network = 'x' | 'linkedin' | 'instagram' | 'youtube' | 'facebook'
const networks: { value: Network; label: string; icon: unknown; example: string }[] = [
  { value: 'x', label: 'إكس (تويتر)', icon: Twitter, example: 'https://x.com/...' },
  { value: 'linkedin', label: 'لينكدإن', icon: Linkedin, example: 'https://www.linkedin.com/company/...' },
  { value: 'instagram', label: 'إنستغرام', icon: Instagram, example: 'https://www.instagram.com/...' },
  { value: 'youtube', label: 'يوتيوب', icon: Youtube, example: 'https://www.youtube.com/@...' },
  { value: 'facebook', label: 'فيسبوك', icon: Facebook, example: 'https://www.facebook.com/...' },
]

const toast = useToast()
const { confirm } = useConfirm()
const loading = ref(true)
const loadError = ref('')
const saving = ref(false)
const errors = ref<Record<string, string>>({})

const form = reactive({ email: '', phone: '', address: '', links: [] as { network: Network; url: string }[] })
let saved = ''
const snapshot = () => JSON.stringify(form)
const dirty = computed(() => !loading.value && snapshot() !== saved)

/** Index in the request of each setting, to map the server's errors (settings.2.value) back to fields. */
const order = [
  ['contact', 'email'],
  ['contact', 'phone'],
  ['contact', 'address'],
  ['social', 'links'],
] as const

function fill(items: AdminSetting[]) {
  const get = (g: string, k: string) => items.find((s) => s.group === g && s.key === k)?.value
  const text = (v: unknown) => (typeof v === 'string' ? v : '')
  form.email = text(get('contact', 'email'))
  form.phone = text(get('contact', 'phone'))
  form.address = text(get('contact', 'address'))
  const links = get('social', 'links')
  form.links = Array.isArray(links)
    ? links.filter((l) => l && typeof l.url === 'string').map((l) => ({ network: l.network as Network, url: l.url as string }))
    : []
  saved = snapshot()
}

onMounted(async () => {
  try {
    fill(await settingsApi.all())
  } catch (e) {
    loadError.value = e instanceof Error ? e.message : ''
  } finally {
    loading.value = false
  }
})

function addLink() {
  const used = new Set(form.links.map((l) => l.network))
  form.links.push({ network: networks.find((n) => !used.has(n.value))?.value ?? 'x', url: '' })
}

/** Light checks before sending, in Arabic; the server has the final word. */
function check(): Record<string, string> {
  const out: Record<string, string> = {}
  if (form.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) out.email = 'اكتب البريد بصيغة صحيحة، مثل info@rhc.org.sa.'
  if (form.phone && !/^\+?[0-9][0-9 ()-]{5,28}$/.test(form.phone.trim())) out.phone = 'أرقام فقط، ويمكن أن يبدأ بـ +، مثل +966 11 000 0000.'
  form.links.forEach((l, i) => {
    if (!/^https:\/\/\S+\.\S+/i.test(l.url.trim())) out[`links.${i}`] = 'اكتب الرابط كاملًا يبدأ بـ https://'
  })
  return out
}

async function save() {
  errors.value = check()
  if (Object.keys(errors.value).length) {
    toast.error('راجع الخانات المعلّمة بالأحمر ثم احفظ.')
    return
  }
  saving.value = true
  const values: Record<string, unknown> = {
    'contact.email': form.email.trim() || null,
    'contact.phone': form.phone.trim() || null,
    'contact.address': form.address.trim() || null,
    'social.links': form.links.map((l) => ({ network: l.network, url: l.url.trim() })),
  }
  try {
    fill(await settingsApi.update(order.map(([group, key]) => ({ group, key, value: values[`${group}.${key}`] }))))
    toast.success('حُفظت الإعدادات، وتظهر على الموقع خلال دقيقة.')
  } catch (e) {
    if (e instanceof ApiError && e.status === 422) {
      const out: Record<string, string> = {}
      order.forEach(([, key], i) => {
        const field = { email: 'email', phone: 'phone', address: 'address', links: 'links' }[key]
        const msg = e.field(`settings.${i}.value`)
        if (msg) out[field] = msg
        if (key === 'links') form.links.forEach((_, j) => {
          const m = e.field(`settings.${i}.value.${j}.url`) ?? e.field(`settings.${i}.value.${j}.network`)
          if (m) out[`links.${j}`] = m
        })
      })
      errors.value = out
      toast.error('راجع الخانات المعلّمة بالأحمر ثم احفظ.')
    } else toast.error('تعذّر الحفظ. حاول مرة أخرى.')
  } finally {
    saving.value = false
  }
}

onBeforeRouteLeave(async () =>
  !dirty.value ||
  (await confirm({ title: 'تعديلات لم تُحفظ', message: 'إذا خرجت الآن تضيع التعديلات.', confirmLabel: 'اخرج بدون حفظ', danger: true })),
)
</script>

<template>
  <section class="pb-24">
    <PageHead title="الإعدادات" description="بيانات التواصل وحسابات التواصل الاجتماعي كما تظهر في الموقع." />

    <p v-if="loadError" role="alert" class="card p-6 text-danger">تعذّر تحميل الإعدادات. {{ loadError }}</p>
    <div v-else-if="loading" class="card space-y-4 p-6" aria-busy="true">
      <span v-for="n in 3" :key="n" class="skeleton block h-10" />
    </div>

    <form v-else id="settings-form" class="space-y-6" novalidate @submit.prevent="save">
      <!-- Contact details -->
      <div class="card p-6">
        <h2 class="text-lg font-bold">بيانات التواصل</h2>
        <p class="mt-1 text-sm text-ink-muted">تظهر في رأس الموقع، وفي صفحتي «تواصل معنا» و«ادعم رُقي»، وفي أسفل الموقع.</p>
        <div class="mt-6 grid gap-5 md:grid-cols-2">
          <div>
            <label for="s-email" class="label">البريد الإلكتروني</label>
            <input id="s-email" v-model="form.email" type="email" dir="ltr" class="input text-end" placeholder="info@rhc.org.sa" :aria-invalid="!!errors.email" />
            <p v-if="errors.email" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ errors.email }}</p>
            <p v-else class="hint">إذا تركته فارغًا يظهر info@rhc.org.sa.</p>
          </div>
          <div>
            <label for="s-phone" class="label">رقم الهاتف <span class="font-normal text-ink-muted">(اختياري)</span></label>
            <input id="s-phone" v-model="form.phone" type="tel" dir="ltr" class="input text-end" placeholder="+966 11 000 0000" :aria-invalid="!!errors.phone" />
            <p v-if="errors.phone" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ errors.phone }}</p>
            <p v-else class="hint">لا يظهر في الموقع حتى تكتبه.</p>
          </div>
          <div class="md:col-span-2">
            <label for="s-address" class="label">العنوان <span class="font-normal text-ink-muted">(اختياري)</span></label>
            <input id="s-address" v-model="form.address" class="input" maxlength="200" placeholder="الرياض، المملكة العربية السعودية" :aria-invalid="!!errors.address" />
            <p v-if="errors.address" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ errors.address }}</p>
            <p v-else class="hint">لا يظهر في الموقع حتى تكتبه.</p>
          </div>
        </div>
      </div>

      <!-- Social accounts -->
      <div class="card p-6">
        <h2 class="text-lg font-bold">حسابات التواصل الاجتماعي</h2>
        <p class="mt-1 text-sm text-ink-muted">تظهر أيقوناتها في أسفل الموقع. بدون حسابات لا تظهر الأيقونات.</p>
        <ul v-if="form.links.length" class="mt-6 space-y-3">
          <li v-for="(l, i) in form.links" :key="i">
            <div class="flex flex-wrap items-center gap-2">
              <UiSelect
                v-model="l.network"
                :options="networks"
                bordered
                rounded
                trigger-class="input"
                class="w-44 shrink-0"
                :aria-label="`المنصة ${i + 1}`"
              />
              <input
                v-model="l.url"
                type="url"
                dir="ltr"
                class="input min-w-48 flex-1"
                :placeholder="networks.find((n) => n.value === l.network)?.example"
                :aria-label="`رابط الحساب ${i + 1}`"
                :aria-invalid="!!errors[`links.${i}`]"
              />
              <button type="button" class="btn-icon is-danger" :aria-label="`احذف الحساب ${i + 1}`" title="احذف" @click="form.links.splice(i, 1)">
                <Trash2 />
              </button>
            </div>
            <p v-if="errors[`links.${i}`]" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ errors[`links.${i}`] }}</p>
          </li>
        </ul>
        <p v-else class="mt-6 rounded-md border border-dashed border-line-strong p-4 text-sm text-ink-muted">لا حسابات بعد.</p>
        <button v-if="form.links.length < 8" type="button" class="btn btn-outline btn-sm mt-4" @click="addLink"><Plus /> أضف حسابًا</button>
      </div>
    </form>

    <!-- Save bar -->
    <div v-if="dirty" class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-surface lg:start-(--adm-sidebar)">
      <div class="mx-auto flex max-w-content items-center gap-3 px-4 py-3 sm:px-8">
        <p class="me-auto text-sm text-ink-muted">تعديلات لم تُحفظ بعد.</p>
        <button type="submit" form="settings-form" class="btn btn-primary min-w-28" :disabled="saving">{{ saving ? 'يحفظ…' : 'احفظ' }}</button>
      </div>
    </div>
  </section>
</template>
