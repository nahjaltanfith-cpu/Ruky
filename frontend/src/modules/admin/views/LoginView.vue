<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowUpRight, CircleAlert, Mail } from 'lucide-vue-next'
import { useAsync } from '@/core/utils/useAsync'
import { safeRedirect } from '@/router/guards'
import { org } from '@/modules/public/content/site'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import BrandPattern from '@/shared/components/brand/BrandPattern.vue'
import { useAuthStore } from '../stores/auth'
import { useToast } from '../composables/useToast'
import ToastStack from '../components/ToastStack.vue'
import '../admin.css'

/**
 * Dark login: the form on a navy card (start side), the brand panel with the signature pattern beside it
 * (lg and up). Accounts are created by the site admin, so there is no sign-up, and «نسيت كلمة المرور؟»
 * tells the user whom to ask instead of sending a reset e-mail.
 */
const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const toast = useToast()

const form = reactive({ email: '', password: '', remember: false })
const { loading, error, run } = useAsync(auth.login)

// Empty fields are answered here, in Arabic, before any request.
const missing = ref('')

async function submit(): Promise<void> {
  missing.value = !form.email.trim() || !form.password ? 'اكتب البريد الإلكتروني وكلمة المرور.' : ''
  if (missing.value) return
  await run({ ...form })
  form.password = ''
  if (!error.value) {
    await router.replace(safeRedirect(route.query.redirect))
  }
}

function forgot(): void {
  toast.info('تواصل مع مدير الموقع ليعيد تعيين كلمة المرور لك.')
}
</script>

<template>
  <main class="adm theme-dark min-h-dvh lg:grid lg:grid-cols-2">
    <!-- Form (the start side: right in RTL) -->
    <section class="flex min-h-dvh items-center justify-center px-4 py-12 sm:px-8">
      <div class="w-full max-w-md">
        <BrandLogo variant="reversed" class="mx-auto mb-10 w-36 lg:hidden" />

        <form class="card space-y-5 p-6 shadow-1 sm:p-10" novalidate @submit.prevent="submit">
          <div class="text-center">
            <h1 class="text-2xl font-extrabold sm:text-3xl">تسجيل الدخول</h1>
            <p class="mt-2 text-sm text-ink-muted">لوحة تحكم موقع جمعية رُقي</p>
          </div>

          <div class="pt-2">
            <label for="login-email" class="label">البريد الإلكتروني</label>
            <input
              id="login-email"
              v-model="form.email"
              type="email"
              name="email"
              dir="ltr"
              class="input h-12 text-end"
              autocomplete="username"
              required
              :aria-invalid="!!(missing || error)"
              :aria-describedby="missing || error ? 'login-error' : undefined"
            />
          </div>
          <div>
            <label for="login-password" class="label">كلمة المرور</label>
            <input
              id="login-password"
              v-model="form.password"
              type="password"
              name="password"
              dir="ltr"
              class="input h-12 text-end"
              autocomplete="current-password"
              required
              :aria-invalid="!!(missing || error)"
              :aria-describedby="missing || error ? 'login-error' : undefined"
            />
          </div>

          <div class="flex items-center justify-between gap-4">
            <label class="flex cursor-pointer items-center gap-2 text-sm">
              <input v-model="form.remember" type="checkbox" name="remember" class="size-4 accent-accent" />
              تذكرني على هذا الجهاز
            </label>
            <button type="button" class="rounded-sm text-sm font-semibold text-accent-text hover:underline" @click="forgot">
              نسيت كلمة المرور؟
            </button>
          </div>

          <p v-if="missing || error" id="login-error" role="alert" class="field-error">
            <CircleAlert :size="16" :stroke-width="1.5" class="shrink-0" aria-hidden="true" />
            {{ missing || error?.field('email') || error?.message }}
          </p>

          <button type="submit" class="btn btn-accent h-12 w-full text-md" :disabled="loading">
            {{ loading ? 'يدخل…' : 'دخول' }}
          </button>

          <p class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 border-t border-line pt-5 text-sm text-ink-muted">
            <a href="/" class="inline-flex items-center gap-1 rounded-sm hover:text-ink">
              الموقع <ArrowUpRight :size="16" :stroke-width="1.5" aria-hidden="true" />
            </a>
            <span aria-hidden="true">|</span>
            <a :href="`mailto:${org.email}`" dir="ltr" class="inline-flex items-center gap-1 rounded-sm hover:text-ink">
              <Mail :size="16" :stroke-width="1.5" aria-hidden="true" /> {{ org.email }}
            </a>
          </p>
        </form>
      </div>
    </section>

    <!-- Brand panel: the signature pattern, the logo and line on a solid navy block (guide p.07) -->
    <aside class="pattern relative hidden overflow-hidden border-s border-line lg:block" aria-hidden="true">
      <div class="absolute inset-0 opacity-25">
        <BrandPattern :cols="14" :rows="20" :seed="21" :density="0.4" />
      </div>
      <div class="absolute inset-0 grid place-items-center p-12">
        <div class="bg-navy px-12 py-10 text-center">
          <BrandLogo variant="reversed" class="mx-auto w-48" />
          <p class="mt-8 font-heading text-2xl font-bold text-ivory"># رُقي</p>
          <p class="mt-2 max-w-xs text-md text-ink-muted">{{ org.tagline }}</p>
        </div>
      </div>
    </aside>

    <ToastStack />
  </main>
</template>
