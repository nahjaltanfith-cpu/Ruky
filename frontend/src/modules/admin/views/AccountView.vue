<script setup lang="ts">
import { computed, reactive, ref, useTemplateRef } from 'vue'
import { CircleAlert } from 'lucide-vue-next'
import { ApiError } from '@/core/api/errors'
import { authApi } from '../api/auth'
import { useAuthStore } from '../stores/auth'
import { useToast } from '../composables/useToast'
import PageHead from '../components/PageHead.vue'
import PasswordInput from '../components/PasswordInput.vue'
import type { RoleName } from '../types'

/**
 * «حسابي»: every signed-in user, whatever the role, changes their own name and password here.
 * The e-mail (the login) and the role stay with whoever manages users, so they are shown, not edited.
 */
const auth = useAuthStore()
const toast = useToast()

const roleLabels: Record<RoleName, string> = {
  super_admin: 'المدير العام',
  admin: 'مدير',
  editor: 'محرّر المحتوى',
  author: 'كاتب',
}
const roles = computed(() => (auth.user?.roles ?? []).map((r) => roleLabels[r] ?? r).join('، '))

// Name
const name = ref(auth.user?.name ?? '')
const nameError = ref('')
const savingName = ref(false)
const nameChanged = computed(() => name.value.trim() !== (auth.user?.name ?? ''))

async function saveName(): Promise<void> {
  nameError.value = name.value.trim() ? '' : 'اكتب اسمك.'
  if (nameError.value || !nameChanged.value) return
  savingName.value = true
  try {
    await auth.updateName(name.value.trim())
    name.value = auth.user?.name ?? ''
    toast.success('حُفظ اسمك.')
  } catch (e) {
    nameError.value = (e instanceof ApiError && e.field('name')) || ''
    if (!nameError.value) toast.error('تعذّر الحفظ. حاول مرة أخرى.')
  } finally {
    savingName.value = false
  }
}

// Password
const pw = reactive({ current_password: '', password: '', password_confirmation: '' })
const pwErrors = ref<Partial<Record<keyof typeof pw, string>>>({})
const savingPw = ref(false)
const inputs = [useTemplateRef<InstanceType<typeof PasswordInput>>('pw1'), useTemplateRef<InstanceType<typeof PasswordInput>>('pw2'), useTemplateRef<InstanceType<typeof PasswordInput>>('pw3')]

/** Light checks before sending, in Arabic; the server has the final word (and checks the current one). */
function check(): typeof pwErrors.value {
  const out: typeof pwErrors.value = {}
  if (!pw.current_password) out.current_password = 'اكتب كلمة المرور الحالية.'
  if (pw.password.length < 12) out.password = 'كلمة المرور الجديدة 12 حرفًا على الأقل.'
  else if (pw.password === pw.current_password) out.password = 'كلمة المرور الجديدة يجب أن تختلف عن الحالية.'
  if (!out.password && pw.password_confirmation !== pw.password) out.password_confirmation = 'التأكيد لا يطابق كلمة المرور الجديدة.'
  return out
}

async function savePassword(): Promise<void> {
  pwErrors.value = check()
  if (Object.keys(pwErrors.value).length) return
  savingPw.value = true
  try {
    await authApi.updatePassword({ ...pw })
    Object.assign(pw, { current_password: '', password: '', password_confirmation: '' })
    inputs.forEach((i) => i.value?.hide())
    toast.success('تغيّرت كلمة المرور. استخدم الجديدة في الدخول القادم.')
  } catch (e) {
    if (e instanceof ApiError && e.status === 422) {
      pwErrors.value = {
        current_password: e.field('current_password'),
        password: e.field('password'),
      }
    } else if (e instanceof ApiError && e.status === 429) {
      toast.error('محاولات كثيرة. انتظر دقيقة ثم حاول مرة أخرى.')
    } else toast.error('تعذّر تغيير كلمة المرور. حاول مرة أخرى.')
  } finally {
    savingPw.value = false
  }
}
</script>

<template>
  <section>
    <PageHead title="حسابي" description="اسمك كما يظهر في اللوحة، وكلمة المرور التي تدخل بها." />

    <div class="grid items-start gap-6 lg:grid-cols-2">
      <!-- My details -->
      <form class="card space-y-5 p-6" novalidate @submit.prevent="saveName">
        <h2 class="text-lg font-bold">بياناتي</h2>
        <div>
          <label for="acc-name" class="label">الاسم</label>
          <input id="acc-name" v-model="name" class="input" maxlength="255" autocomplete="name" :aria-invalid="!!nameError" />
          <p v-if="nameError" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ nameError }}</p>
        </div>
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
          <div>
            <dt class="label">البريد الإلكتروني</dt>
            <dd dir="ltr" class="text-end font-semibold">{{ auth.user?.email }}</dd>
          </div>
          <div>
            <dt class="label">الصلاحية</dt>
            <dd class="font-semibold">{{ roles }}</dd>
          </div>
        </dl>
        <p class="hint">لتغيير البريد أو الصلاحية تواصل مع مدير الموقع.</p>
        <button type="submit" class="btn btn-primary min-w-28" :disabled="savingName || !nameChanged">
          {{ savingName ? 'يحفظ…' : 'احفظ الاسم' }}
        </button>
      </form>

      <!-- Password -->
      <form class="card space-y-5 p-6" novalidate @submit.prevent="savePassword">
        <h2 class="text-lg font-bold">كلمة المرور</h2>
        <!-- Lets the browser's password manager know which account this is -->
        <input type="email" name="username" autocomplete="username" :value="auth.user?.email" hidden readonly />
        <div>
          <label for="acc-current" class="label">كلمة المرور الحالية</label>
          <PasswordInput
            id="acc-current"
            ref="pw1"
            v-model="pw.current_password"
            autocomplete="current-password"
            :aria-invalid="!!pwErrors.current_password"
            :aria-describedby="pwErrors.current_password ? 'acc-current-error' : undefined"
          />
          <p v-if="pwErrors.current_password" id="acc-current-error" class="field-error">
            <CircleAlert :size="16" aria-hidden="true" />{{ pwErrors.current_password }}
          </p>
        </div>
        <div>
          <label for="acc-new" class="label">كلمة المرور الجديدة</label>
          <PasswordInput
            id="acc-new"
            ref="pw2"
            v-model="pw.password"
            autocomplete="new-password"
            :aria-invalid="!!pwErrors.password"
            aria-describedby="acc-new-note"
          />
          <p v-if="pwErrors.password" id="acc-new-note" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ pwErrors.password }}</p>
          <p v-else id="acc-new-note" class="hint">12 حرفًا على الأقل، فيها حرف كبير وحرف صغير ورقم ورمز.</p>
        </div>
        <div>
          <label for="acc-confirm" class="label">تأكيد كلمة المرور الجديدة</label>
          <PasswordInput
            id="acc-confirm"
            ref="pw3"
            v-model="pw.password_confirmation"
            autocomplete="new-password"
            :aria-invalid="!!pwErrors.password_confirmation"
            :aria-describedby="pwErrors.password_confirmation ? 'acc-confirm-error' : undefined"
          />
          <p v-if="pwErrors.password_confirmation" id="acc-confirm-error" class="field-error">
            <CircleAlert :size="16" aria-hidden="true" />{{ pwErrors.password_confirmation }}
          </p>
        </div>
        <button type="submit" class="btn btn-primary min-w-28" :disabled="savingPw">
          {{ savingPw ? 'يغيّر…' : 'غيّر كلمة المرور' }}
        </button>
      </form>
    </div>
  </section>
</template>
