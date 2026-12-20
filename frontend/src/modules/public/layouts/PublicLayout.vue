<script setup lang="ts">
import { onMounted } from 'vue'
import { useSiteSettingsStore } from '../stores/settings'

// Structure only: visual design is owned by the design system skill.
const site = useSiteSettingsStore()
onMounted(() => site.load().catch(() => undefined))
</script>

<template>
  <div class="public-layout">
    <header>
      <RouterLink :to="{ name: 'home' }">{{ site.get<string>('general', 'site_name') }}</RouterLink>
      <nav>
        <RouterLink :to="{ name: 'posts' }">الأخبار</RouterLink>
        <RouterLink :to="{ name: 'contact' }">تواصل معنا</RouterLink>
      </nav>
    </header>
    <main>
      <RouterView />
    </main>
    <footer />
  </div>
</template>
