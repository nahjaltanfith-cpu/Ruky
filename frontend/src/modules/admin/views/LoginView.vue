<script setup lang="ts">
import { reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAsync } from '@/core/utils/useAsync'
import { safeRedirect } from '@/router/guards'
import { useAuthStore } from '../stores/auth'
import BrandLogo from '@/shared/components/brand/BrandLogo.vue'
import '../admin.css'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const form = reactive({ email: '', password: '', remember: false })
const { loading, error, run } = useAsync(auth.login)

async function submit(): Promise<void> {
  await run({ ...form })
  form.password = ''
  if (!error.value) {
    await router.replace(safeRedirect(route.query.redirect))
  }
}
</script>

<template>
  <main class="adm grid min-h-dvh place-items-center px-4 py-12">
    <div class="w-full max-w-sm">
      <BrandLogo class="mx-auto w-40" />
      <form class="card mt-8 space-y-5 p-6 sm:p-8" novalidate @submit.prevent="submit">
        <div>
          <h1 class="text-xl font-extrabold">دخول لوحة التحكم</h1>
          <p class="mt-1 text-sm text-ink-muted">لتعديل محتوى موقع جمعية رُقي.</p>
        </div>
        <div>
          <label for="login-email" class="label">البريد الإلكتروني</label>
          <input
            id="login-email"
            v-model="form.email"
            type="email"
            name="email"
            dir="ltr"
            class="input text-end"
            autocomplete="username"
            required
            :aria-invalid="!!error"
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
            class="input text-end"
            autocomplete="current-password"
            required
            :aria-invalid="!!error"
          />
        </div>
        <label class="flex items-center gap-2 text-sm">
          <input v-model="form.remember" type="checkbox" name="remember" class="size-4 accent-navy" />
          تذكرني على هذا الجهاز
        </label>
        <p v-if="error" role="alert" class="field-error">{{ error.field('email') ?? error.message }}</p>
        <button type="submit" class="btn btn-primary w-full" :disabled="loading">{{ loading ? 'يدخل…' : 'دخول' }}</button>
      </form>
    </div>
  </main>
</template>
