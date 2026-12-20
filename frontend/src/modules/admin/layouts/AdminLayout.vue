<script setup lang="ts">
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { adminNavigation } from '../navigation'

// Structure only: visual design is owned by the design system skill.
const auth = useAuthStore()
const router = useRouter()

const nav = computed(() => adminNavigation.filter((item) => auth.canAny(item.permissions)))

async function logout(): Promise<void> {
  await auth.logout()
  await router.replace({ name: 'admin.login' })
}
</script>

<template>
  <div class="admin-layout">
    <aside>
      <nav aria-label="لوحة التحكم">
        <RouterLink :to="{ name: 'admin.dashboard' }">الرئيسية</RouterLink>
        <RouterLink v-for="item in nav" :key="item.route" :to="{ name: item.route }">
          {{ item.label }}
        </RouterLink>
      </nav>
    </aside>
    <div>
      <header>
        <span>{{ auth.user?.name }}</span>
        <button type="button" @click="logout">تسجيل الخروج</button>
      </header>
      <main>
        <RouterView />
      </main>
    </div>
  </div>
</template>
