<script setup lang="ts">
import { useContactForm } from '../composables/useContactForm'

const { form, submit, sent, loading, error } = useContactForm()
</script>

<template>
  <section>
    <form novalidate @submit.prevent="submit">
      <label>
        الاسم
        <input v-model="form.name" name="name" autocomplete="name" required maxlength="120" />
      </label>
      <small v-if="error?.field('name')">{{ error.field('name') }}</small>

      <label>
        البريد الإلكتروني
        <input
          v-model="form.email"
          type="email"
          name="email"
          autocomplete="email"
          required
          maxlength="255"
        />
      </label>
      <small v-if="error?.field('email')">{{ error.field('email') }}</small>

      <label>
        الموضوع
        <input v-model="form.subject" name="subject" maxlength="200" />
      </label>

      <label>
        الرسالة
        <textarea v-model="form.message" name="message" required minlength="10" maxlength="5000" />
      </label>
      <small v-if="error?.field('message')">{{ error.field('message') }}</small>

      <!-- Honeypot: hidden from people and assistive tech, bots fill it. -->
      <input
        v-model="form.website"
        name="website"
        type="text"
        tabindex="-1"
        autocomplete="off"
        aria-hidden="true"
        hidden
      />

      <button type="submit" :disabled="loading">إرسال</button>
      <p v-if="sent" role="status">تم استلام رسالتك.</p>
      <p v-else-if="error && error.kind !== 'validation'" role="alert">{{ error.message }}</p>
    </form>
  </section>
</template>
