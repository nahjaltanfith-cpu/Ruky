<script setup lang="ts">
import { onMounted } from 'vue'
import { ArrowLeft, Mail, PencilLine, RotateCw } from 'lucide-vue-next'
import PageHead from '../components/PageHead.vue'
import { sitePages } from '../content/schemas'
import { timeAgo } from '../lib/format'
import { useAuthStore } from '../stores/auth'
import { useCmsSections } from '../stores/sections'
import { useInbox } from '../composables/useInbox'

/** Start screen: the site's pages, what each holds and when it was last changed. No stat cards. */
const auth = useAuthStore()
const store = useCmsSections()
const { unread } = useInbox()
onMounted(() => auth.can('content.manage') && store.load())

const edited = (keys: string[]) => store.lastEdit([...new Set(keys)] as never)
</script>

<template>
  <section>
    <PageHead title="لوحة التحكم" description="عدّل نصوص الموقع وصوره وملفاته. يظهر التعديل للزوار فور الحفظ.">
      <RouterLink v-if="auth.can('content.manage')" :to="{ name: 'admin.live' }" class="btn btn-primary"><PencilLine /> التعديل المرئي</RouterLink>
    </PageHead>

    <RouterLink
      v-if="auth.can('messages.view') && unread"
      :to="{ name: 'admin.messages' }"
      class="card mb-6 flex items-center gap-4 px-6 py-4 transition-colors duration-(--duration) ease-brand hover:bg-bg"
    >
      <Mail :size="20" :stroke-width="1.5" class="shrink-0 text-accent-text" aria-hidden="true" />
      <p class="min-w-0 flex-1 font-semibold">
        {{ unread === 1 ? 'رسالة جديدة' : `${unread} رسائل جديدة` }} من نموذج «تواصل معنا»
      </p>
      <span class="text-sm text-ink-muted">افتح الرسائل</span>
      <ArrowLeft :size="20" :stroke-width="1.5" class="shrink-0 text-ink-muted" aria-hidden="true" />
    </RouterLink>

    <template v-if="auth.can('content.manage')">
      <div v-if="store.error" class="card p-8 text-center" role="alert">
        <p class="font-semibold">تعذّر تحميل محتوى الموقع.</p>
        <p class="mt-1 text-sm text-ink-muted">{{ store.error }}</p>
        <button type="button" class="btn btn-outline btn-sm mt-4" @click="store.load(true)"><RotateCw /> حاول مرة أخرى</button>
      </div>

      <ul v-else class="card divide-y divide-line">
        <li v-for="p in sitePages" :key="p.key">
          <RouterLink
            :to="{ name: 'admin.site', params: { page: p.key } }"
            class="group flex items-center gap-4 px-6 py-4 transition-colors duration-(--duration) ease-brand hover:bg-bg"
          >
            <div class="min-w-0 flex-1">
              <p class="font-heading font-bold">{{ p.label }}</p>
              <p class="text-sm text-ink-muted">{{ p.description }}</p>
            </div>
            <div class="hidden shrink-0 text-end text-sm text-ink-muted sm:block">
              <p>{{ p.blocks.length }} أجزاء</p>
              <p v-if="store.loading && !store.loaded" class="skeleton mt-1 h-4 w-28" aria-hidden="true" />
              <p v-else-if="edited(p.blocks.map((b) => b.section))">
                آخر تعديل {{ timeAgo(edited(p.blocks.map((b) => b.section))?.updated_at) }}
                <template v-if="edited(p.blocks.map((b) => b.section))?.updated_by">· {{ edited(p.blocks.map((b) => b.section))?.updated_by?.name }}</template>
              </p>
              <p v-else>لم يُعدَّل بعد</p>
            </div>
            <ArrowLeft :size="20" :stroke-width="1.5" class="shrink-0 text-ink-muted group-hover:text-ink" aria-hidden="true" />
          </RouterLink>
        </li>
      </ul>
    </template>
    <p v-else class="card p-6 text-ink-muted">اختر قسمًا من القائمة الجانبية.</p>
  </section>
</template>
