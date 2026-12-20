<script setup lang="ts">
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
</script>

<template>
  <section>
    <h1>مرحبًا {{ auth.user?.name }}</h1>
  </section>
</template>
