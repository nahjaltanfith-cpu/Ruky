<script setup lang="ts">
import UiSelect from '@/shared/components/ui/UiSelect.vue'
import { computed } from 'vue'
import { History } from 'lucide-vue-next'
import { auditLogsApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'
import { fullDate, timeAgo } from '../../lib/format'
import type { AuditLog } from '../../types'
import PageHead from '../../components/PageHead.vue'
import AdminPager from '../../components/AdminPager.vue'

/** Who did what and when, newest first; read only. */
const actions: Record<string, string> = {
  created: 'أضاف',
  updated: 'عدّل',
  deleted: 'حذف',
  restored: 'استرجع',
  published: 'نشر',
  uploaded: 'رفع',
  logged_in: 'دخل إلى اللوحة',
  logged_out: 'خرج من اللوحة',
  login_failed: 'محاولة دخول فاشلة',
  roles_changed: 'غيّر الصلاحيات',
  password_changed: 'غيّر كلمة مروره',
}
const actionOptions = [{ value: '', label: 'كل العمليات' }, ...Object.entries(actions).map(([value, label]) => ({ value, label }))]
const subjects: Record<string, string> = {
  SiteSection: 'محتوى الموقع',
  Setting: 'الإعدادات',
  User: 'مستخدم',
  Media: 'ملف',
  ContactMessage: 'رسالة تواصل',
}
const sections: Record<string, string> = {
  identity: 'الهوية',
  about: 'من نحن والواجهة',
  values: 'القيم',
  goals: 'الأهداف',
  paths: 'مسارك معنا',
  programs: 'البرامج',
  services: 'الخدمات',
  governance: 'الحوكمة',
}

const { filters, data, loading, error, setPage } = useResourceList(auditLogsApi.list, { per_page: 25 })

const action = computed({
  get: () => (typeof filters.action === 'string' ? filters.action : ''),
  set: (v: string) => {
    filters.action = v || undefined
    filters.page = 1
  },
})

const isLogin = (log: AuditLog) => log.action.startsWith('log')

/** «محتوى الموقع: القيم» / «الإعدادات: contact.email» / «مستخدم #4». */
function subject(log: AuditLog): string {
  if (!log.subject_type || isLogin(log)) return ''
  const type = log.subject_type.split('\\').pop() ?? ''
  const name = subjects[type] ?? type
  const label = log.subject_label
  if (label) return `${name}: ${type === 'SiteSection' ? (sections[label] ?? label) : label}`
  return log.subject_id ? `${name} #${log.subject_id}` : name
}
</script>

<template>
  <section>
    <PageHead title="سجل العمليات" description="كل تعديل ودخول إلى اللوحة، بالأحدث أولًا. لا يمكن تعديله أو حذفه." />

    <div class="mb-4 flex flex-wrap items-center gap-3">
      <label for="audit-action" class="text-sm font-semibold">العملية</label>
      <UiSelect id="audit-action" v-model="action" :options="actionOptions" bordered rounded trigger-class="input" class="w-56" />
    </div>

    <p v-if="error" role="alert" class="card p-6 text-danger">تعذّر تحميل السجل. {{ error.message }}</p>

    <div v-else-if="loading && !data" class="card space-y-3 p-5" aria-busy="true">
      <span v-for="n in 6" :key="n" class="skeleton block h-10" />
    </div>

    <template v-else-if="data">
      <div v-if="!data.data.length" class="card flex flex-col items-center gap-3 p-12 text-center text-ink-muted">
        <History :size="24" aria-hidden="true" />
        <p>لا عمليات مسجّلة{{ action ? ' من هذا النوع' : '' }}.</p>
      </div>

      <div v-else class="card relative overflow-x-auto" :aria-busy="loading">
        <table class="w-full min-w-160 text-sm">
          <thead class="border-b border-line text-xs text-ink-muted">
            <tr>
              <th class="px-5 py-3 text-start font-semibold">الوقت</th>
              <th class="px-5 py-3 text-start font-semibold">المستخدم</th>
              <th class="px-5 py-3 text-start font-semibold">العملية</th>
              <th class="px-5 py-3 text-start font-semibold">عنوان IP</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-line">
            <tr v-for="log in data.data" :key="log.id">
              <td class="whitespace-nowrap px-5 py-3 text-ink-muted">
                <time :datetime="log.created_at" :title="fullDate(log.created_at)">{{ timeAgo(log.created_at) }}</time>
              </td>
              <td class="px-5 py-3 font-semibold">{{ log.user?.name ?? '—' }}</td>
              <td class="px-5 py-3">
                <span :class="log.action === 'login_failed' ? 'text-danger' : ''">{{ actions[log.action] ?? log.action }}</span>
                <span v-if="subject(log)" class="text-ink-muted"> · {{ subject(log) }}</span>
              </td>
              <td class="px-5 py-3 text-ink-muted"><span dir="ltr">{{ log.ip_address ?? '—' }}</span></td>
            </tr>
          </tbody>
        </table>
      </div>
      <AdminPager :meta="data.meta" @change="setPage" />
    </template>
  </section>
</template>
