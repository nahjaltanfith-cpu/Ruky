<script setup lang="ts">
import { onMounted, shallowRef } from 'vue'
import { useRouter } from 'vue-router'
import { categoriesApi, postsApi } from '../../api'
import { useResourceForm } from '../../composables/useResourceForm'
import { useAuthStore } from '../../stores/auth'
import type { AdminCategory, PostPayload } from '../../types'

const props = defineProps<{ id?: string }>()
const router = useRouter()
const auth = useAuthStore()
const categories = shallowRef<AdminCategory[]>([])

const { form, load, save, saving, saveError, loadError } = useResourceForm({
  empty: (): PostPayload => ({
    title: '',
    slug: null,
    category_id: null,
    excerpt: null,
    content: null,
    status: 'draft',
    is_featured: false,
    published_at: null,
    featured_media_id: null,
    meta_title: null,
    meta_description: null,
  }),
  toForm: (p): PostPayload => ({
    title: p.title,
    slug: p.slug,
    category_id: p.category?.id ?? null,
    excerpt: p.excerpt,
    content: p.content,
    status: p.status,
    is_featured: p.is_featured,
    published_at: p.published_at,
    featured_media_id: p.featured_media?.id ?? null,
    meta_title: p.meta_title,
    meta_description: p.meta_description,
  }),
  get: postsApi.get,
  create: postsApi.create,
  update: postsApi.update,
})

onMounted(async () => {
  categories.value = await categoriesApi.all().catch(() => [])
  if (props.id) await load(Number(props.id))
})

async function submit(): Promise<void> {
  const saved = await save()
  if (saved && !props.id) {
    await router.replace({ name: 'admin.posts.edit', params: { id: saved.id } })
  }
}
</script>

<template>
  <section>
    <p v-if="loadError" role="alert">{{ loadError.message }}</p>
    <form v-else novalidate @submit.prevent="submit">
      <label>
        العنوان
        <input v-model="form.title" required maxlength="255" />
      </label>
      <small v-if="saveError?.field('title')">{{ saveError.field('title') }}</small>

      <label>
        الرابط (slug)
        <input v-model="form.slug" maxlength="190" />
      </label>
      <small v-if="saveError?.field('slug')">{{ saveError.field('slug') }}</small>

      <label>
        القسم
        <select v-model="form.category_id">
          <option :value="null">—</option>
          <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
      </label>

      <label>
        المقتطف
        <textarea v-model="form.excerpt" maxlength="500" />
      </label>

      <!-- Rich text editor goes here; its HTML is cleaned by the server. -->
      <label>
        المحتوى
        <textarea v-model="form.content" />
      </label>

      <label>
        الحالة
        <select v-model="form.status">
          <option value="draft">مسودة</option>
          <option value="published" :disabled="!auth.can('posts.publish')">منشور</option>
          <option value="archived">مؤرشف</option>
        </select>
      </label>

      <p v-if="saveError && saveError.kind !== 'validation'" role="alert">
        {{ saveError.message }}
      </p>
      <button type="submit" :disabled="saving">حفظ</button>
    </form>
  </section>
</template>
