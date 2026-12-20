<script setup lang="ts">
import { reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAsync } from '@/core/utils/useAsync'
import { safeRedirect } from '@/router/guards'
import { useAuthStore } from '../stores/auth'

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
  <main>
    <form novalidate @submit.prevent="submit">
      <h1>تسجيل الدخول</h1>
      <label>
        البريد الإلكتروني
        <input v-model="form.email" type="email" name="email" autocomplete="username" required />
      </label>
      <label>
        كلمة المرور
        <input
          v-model="form.password"
          type="password"
          name="password"
          autocomplete="current-password"
          required
        />
      </label>
      <label>
        <input v-model="form.remember" type="checkbox" name="remember" />
        تذكرني
      </label>
      <p v-if="error" role="alert">{{ error.field('email') ?? error.message }}</p>
      <button type="submit" :disabled="loading">دخول</button>
    </form>
  </main>
</template>
