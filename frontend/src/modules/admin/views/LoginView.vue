<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowUpRight, CircleAlert, Eye, EyeOff, Mail } from 'lucide-vue-next'
import { useAsync } from '@/core/utils/useAsync'
import { safeRedirect } from '@/router/guards'
import { org } from '@/modules/public/content/site'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import { useAuthStore } from '../stores/auth'
import { useToast } from '../composables/useToast'
import ToastStack from '../components/ToastStack.vue'
import '../admin.css'

/**
 * Dark login over one background for the whole page: an office photo with no people (photo rule)
 * under a navy layer. The form card on the start side, the logo and «لوحة تحكم…» beside it (lg and up).
 * Accounts are created by the site admin, so there is no sign-up, and «نسيت كلمة المرور؟» tells the
 * user whom to ask instead of sending a reset e-mail.
 */
const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const toast = useToast()

// The conference room from the vetted people-free pool (tempPhoto.ts), large enough for half a wide screen.
const photo = 'https://images.unsplash.com/photo-1431540015161-0bf868a2d407?w=1600&q=70&auto=format&fit=crop'

const form = reactive({ email: '', password: '', remember: false })
const { loading, error, run } = useAsync(auth.login)
const showPassword = ref(false)

// Empty fields are answered here, in Arabic, before any request.
const missing = ref('')

async function submit(): Promise<void> {
  missing.value = !form.email.trim() || !form.password ? 'اكتب البريد الإلكتروني وكلمة المرور.' : ''
  if (missing.value) return
  await run({ ...form })
  form.password = ''
  showPassword.value = false
  if (!error.value) {
    await router.replace(safeRedirect(route.query.redirect))
  }
}

function forgot(): void {
  toast.info('تواصل مع مدير الموقع ليعيد تعيين كلمة المرور لك.')
}
</script>

<template>
  <main class="adm theme-dark relative isolate min-h-dvh lg:grid lg:grid-cols-2">
    <!-- Background of the whole page: an office photo with no people (photo rule) under a navy layer -->
    <img :src="photo" alt="" class="absolute inset-0 -z-10 size-full object-cover" decoding="async" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-navy/85" aria-hidden="true" />

    <!-- Form (the start side: right in RTL) -->
    <section class="flex min-h-dvh items-center justify-center px-4 py-12 sm:px-8">
      <div class="w-full max-w-md">
        <BrandLogo variant="reversed" class="mx-auto mb-10 w-36 lg:hidden" />

        <form class="card space-y-5 bg-navy p-6 shadow-1 sm:p-10" novalidate @submit.prevent="submit">
          <div class="text-center">
            <h1 class="text-2xl font-extrabold sm:text-3xl">تسجيل الدخول</h1>
            <!-- On wide screens this line sits under the logo beside the form -->
            <p class="mt-2 text-sm text-ink-muted lg:hidden">لوحة تحكم موقع جمعية رُقي</p>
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
            <!-- The eye sits at the far (left) end of the field and shows or hides what was typed -->
            <div class="relative">
              <input
                id="login-password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                name="password"
                dir="ltr"
                class="input h-12 ps-12 text-end"
                autocomplete="current-password"
                required
                :aria-invalid="!!(missing || error)"
                :aria-describedby="missing || error ? 'login-error' : undefined"
              />
              <button
                type="button"
                class="absolute inset-y-0 inset-e-0 grid w-12 place-items-center rounded-sm text-ink-muted transition-colors duration-(--duration) ease-brand hover:text-ink"
                :aria-label="showPassword ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'"
                :title="showPassword ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'"
                :aria-pressed="showPassword"
                @click="showPassword = !showPassword"
              >
                <component :is="showPassword ? EyeOff : Eye" :size="20" :stroke-width="1.5" aria-hidden="true" />
              </button>
            </div>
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

          <!-- The site's button on navy (as in ContactCard): white, square; hover: coral fills from the center outward -->
          <button
            type="submit"
            :disabled="loading"
            class="group relative flex h-14 w-full items-center justify-center overflow-hidden bg-white px-8 font-bold text-navy transition-colors duration-300 ease-brand hover:text-white focus-visible:text-white active:translate-y-px disabled:cursor-not-allowed disabled:opacity-45 disabled:hover:text-navy"
          >
            <span class="fill-center absolute inset-0 bg-accent group-disabled:hidden" aria-hidden="true" />
            <span class="relative">{{ loading ? 'يدخل…' : 'دخول' }}</span>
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

    <!-- Brand side: the logo and the line over the same background -->
    <aside class="hidden lg:block" aria-hidden="true">
      <div class="flex h-full flex-col items-center justify-center p-12 text-center">
        <BrandLogo variant="reversed" class="w-56" />
        <p class="mt-6 font-heading text-xl font-bold text-ivory">لوحة تحكم موقع جمعية رُقي</p>
      </div>
    </aside>

    <ToastStack />
  </main>
</template>
