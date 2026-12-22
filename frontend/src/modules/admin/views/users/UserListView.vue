<script setup lang="ts">
import { computed, reactive, ref } from 'vue'
import { CircleAlert, Pencil, Search, Trash2, UserPlus } from 'lucide-vue-next'
import { ApiError } from '@/core/api/errors'
import { usersApi } from '../../api'
import { useResourceList } from '../../composables/useResourceList'
import { useConfirm } from '../../composables/useConfirm'
import { useToast } from '../../composables/useToast'
import { useAuthStore } from '../../stores/auth'
import { fullDate, timeAgo } from '../../lib/format'
import type { AdminUser, RoleName, UserPayload, UserStatus } from '../../types'
import PageHead from '../../components/PageHead.vue'
import DrawerPanel from '../../components/DrawerPanel.vue'
import AdminPager from '../../components/AdminPager.vue'

/**
 * The people who can sign in to the dashboard: add, edit (name, e-mail, password, role, suspend) and
 * delete. The server enforces the limits too: only the general manager grants manager roles, nobody
 * deletes their own account.
 */
const auth = useAuthStore()
const toast = useToast()
const { confirm } = useConfirm()
const { filters, data, loading, error, reload, setPage } = useResourceList(usersApi.list, { search: '' })

const roleInfo: Record<RoleName, { label: string; text: string }> = {
  super_admin: { label: 'المدير العام', text: 'كل شيء، ومنها إضافة المديرين.' },
  admin: { label: 'مدير', text: 'كل شيء ما عدا إدارة المدير العام.' },
  editor: { label: 'محرّر المحتوى', text: 'صفحات الموقع وصوره وملفات الحوكمة والرسائل.' },
  author: { label: 'كاتب', text: 'صلاحية قديمة للمقالات.' },
}
const isSuper = computed(() => auth.hasRole('super_admin'))
/** Roles this user may grant: managers only by the general manager (same rule as the server). */
const grantable = computed<RoleName[]>(() => (isSuper.value ? ['super_admin', 'admin', 'editor'] : ['editor']))
const roleLabel = (r: RoleName) => roleInfo[r]?.label ?? r

// ---------------------------------------------------------------- search (on Enter or after a pause)
const query = ref('')
let timer = 0
function onSearch() {
  window.clearTimeout(timer)
  timer = window.setTimeout(() => {
    filters.search = query.value.trim()
    filters.page = 1
  }, 300)
}

// ---------------------------------------------------------------- add / edit drawer
const editing = ref<AdminUser | null>(null)
const drawerOpen = ref(false)
const form = reactive<UserPayload>({ name: '', email: '', password: '', password_confirmation: '', status: 'active', roles: ['editor'] })
const saving = ref(false)
const formError = ref<ApiError | null>(null)
const fieldError = (name: string) => formError.value?.field(name) ?? null

function openForm(user: AdminUser | null) {
  editing.value = user
  formError.value = null
  Object.assign(form, {
    name: user?.name ?? '',
    email: user?.email ?? '',
    password: '',
    password_confirmation: '',
    status: user?.status ?? 'active',
    roles: user?.roles?.length ? [...user.roles] : ['editor'],
  })
  drawerOpen.value = true
}
const role = computed({
  get: () => form.roles[0] ?? 'editor',
  set: (r: RoleName) => (form.roles = [r]),
})
/** A role the user has but this editor may not grant stays visible (read-only) in the choice list. */
const roleChoices = computed<RoleName[]>(() => [...new Set([...grantable.value, ...(editing.value?.roles ?? [])])])
const isSelf = computed(() => !!editing.value && editing.value.id === auth.user?.id)

async function save() {
  saving.value = true
  formError.value = null
  const payload: UserPayload = { ...form, roles: [...form.roles] }
  if (!payload.password) {
    delete payload.password
    delete payload.password_confirmation
  }
  try {
    if (editing.value) await usersApi.update(editing.value.id, payload)
    else await usersApi.create(payload)
    toast.success(editing.value ? 'حُفظت بيانات المستخدم.' : 'أُضيف المستخدم. أرسل له البريد وكلمة المرور بطريقة آمنة.')
    drawerOpen.value = false
    await reload()
  } catch (e) {
    formError.value = e instanceof ApiError ? e : null
    if (!(e instanceof ApiError) || e.status !== 422) toast.error('تعذّر الحفظ. حاول مرة أخرى.')
  } finally {
    saving.value = false
  }
}

async function remove(user: AdminUser) {
  const ok = await confirm({
    title: 'حذف المستخدم',
    message: `لن يستطيع «${user.name}» الدخول إلى اللوحة بعد الحذف.`,
    confirmLabel: 'احذف',
    danger: true,
  })
  if (!ok) return
  try {
    await usersApi.remove(user.id)
    toast.success('حُذف المستخدم.')
    await reload()
  } catch {
    toast.error('تعذّر حذف المستخدم.')
  }
}
const canTouch = (u: AdminUser) => !u.roles?.includes('super_admin') || isSuper.value
const statusLabel: Record<UserStatus, string> = { active: 'نشط', suspended: 'موقوف' }
</script>

<template>
  <section>
    <PageHead title="المستخدمون" description="من يستطيع الدخول إلى لوحة التحكم، وصلاحية كل واحد.">
      <button type="button" class="btn btn-primary" @click="openForm(null)"><UserPlus /> أضف مستخدمًا</button>
    </PageHead>

    <div class="toolbar">
      <div class="relative w-full sm:max-w-sm">
        <Search :size="16" :stroke-width="1.5" class="pointer-events-none absolute inset-y-0 start-3 my-auto text-ink-muted" aria-hidden="true" />
        <input v-model="query" type="search" class="input ps-9" placeholder="ابحث بالاسم أو البريد" aria-label="بحث في المستخدمين" @input="onSearch" />
      </div>
      <p v-if="data" class="ms-auto text-sm text-ink-muted max-sm:hidden">المجموع: <span class="font-semibold text-ink tabular-nums">{{ data.meta.total }}</span></p>
    </div>

    <p v-if="error" role="alert" class="card p-6 text-danger">تعذّر تحميل المستخدمين. {{ error.message }}</p>
    <div v-else-if="!data && loading" class="card space-y-3 p-5" aria-busy="true">
      <span v-for="n in 3" :key="n" class="skeleton block h-10" />
    </div>
    <p v-else-if="data && !data.data.length" class="card p-10 text-center text-ink-muted">لا أحد بهذا الاسم أو البريد.</p>

    <div v-else-if="data" class="card relative overflow-x-auto">
      <table class="table w-full min-w-160 text-sm">
        <thead class="border-b border-line text-start text-xs text-ink-muted">
          <tr>
            <th class="px-5 py-3 text-start font-semibold">الاسم</th>
            <th class="px-5 py-3 text-start font-semibold">الصلاحية</th>
            <th class="px-5 py-3 text-start font-semibold">الحالة</th>
            <th class="px-5 py-3 text-start font-semibold">آخر دخول</th>
            <th class="px-5 py-3"><span class="sr-only">إجراءات</span></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">
          <tr v-for="u in data.data" :key="u.id">
            <td class="px-5 py-3">
              <p class="font-semibold">{{ u.name }} <span v-if="u.id === auth.user?.id" class="chip ms-1">أنت</span></p>
              <p class="text-ink-muted"><span dir="ltr">{{ u.email }}</span></p>
            </td>
            <td class="px-5 py-3">
              <span v-for="r in u.roles" :key="r" class="chip me-1 text-ink">{{ roleLabel(r) }}</span>
            </td>
            <td class="px-5 py-3">
              <span :class="['status', u.status === 'active' ? 'status-success' : 'status-warning']">{{ statusLabel[u.status] }}</span>
            </td>
            <td class="px-5 py-3 text-ink-muted">
              <time v-if="u.last_login_at" :datetime="u.last_login_at" :title="fullDate(u.last_login_at)">{{ timeAgo(u.last_login_at) }}</time>
              <span v-else>لم يدخل بعد</span>
            </td>
            <td class="px-5 py-3">
              <div v-if="canTouch(u)" class="flex justify-end gap-1">
                <button type="button" class="btn btn-ghost btn-sm" @click="openForm(u)"><Pencil /> تعديل</button>
                <button
                  v-if="u.id !== auth.user?.id"
                  type="button"
                  class="btn-icon is-danger"
                  :aria-label="`احذف ${u.name}`"
                  title="احذف"
                  @click="remove(u)"
                >
                  <Trash2 />
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <AdminPager v-if="data" :meta="data.meta" @change="setPage" />

    <DrawerPanel
      :open="drawerOpen"
      :title="editing ? `تعديل: ${editing.name}` : 'مستخدم جديد'"
      :note="editing ? '' : 'أرسل له البريد وكلمة المرور بعد الحفظ بطريقة آمنة.'"
      @close="drawerOpen = false"
    >
      <form id="user-form" class="space-y-5" novalidate @submit.prevent="save">
        <div>
          <label for="u-name" class="label">الاسم</label>
          <input id="u-name" v-model="form.name" class="input" maxlength="255" autocomplete="off" :aria-invalid="!!fieldError('name')" />
          <p v-if="fieldError('name')" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ fieldError('name') }}</p>
        </div>
        <div>
          <label for="u-email" class="label">البريد الإلكتروني</label>
          <input
            id="u-email"
            v-model="form.email"
            type="email"
            dir="ltr"
            class="input text-end"
            autocomplete="off"
            :aria-invalid="!!fieldError('email')"
          />
          <p v-if="fieldError('email')" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ fieldError('email') }}</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="u-pass" class="label">
              كلمة المرور <span v-if="editing" class="font-normal text-ink-muted">(اتركها فارغة لتبقى كما هي)</span>
            </label>
            <input
              id="u-pass"
              v-model="form.password"
              type="password"
              dir="ltr"
              class="input"
              autocomplete="new-password"
              :aria-invalid="!!fieldError('password')"
            />
          </div>
          <div>
            <label for="u-pass2" class="label">تأكيد كلمة المرور</label>
            <input id="u-pass2" v-model="form.password_confirmation" type="password" dir="ltr" class="input" autocomplete="new-password" />
          </div>
        </div>
        <p v-if="fieldError('password')" class="field-error -mt-3"><CircleAlert :size="16" aria-hidden="true" />{{ fieldError('password') }}</p>
        <p v-else class="hint -mt-3">12 حرفًا على الأقل، فيها حرف كبير وحرف صغير ورقم ورمز.</p>

        <fieldset>
          <legend class="label">الصلاحية</legend>
          <div class="space-y-2">
            <label
              v-for="r in roleChoices"
              :key="r"
              :class="[
                'flex cursor-pointer items-start gap-3 rounded-md border p-3',
                role === r ? 'border-ink bg-bg' : 'border-line',
                !grantable.includes(r) && 'cursor-not-allowed opacity-45',
              ]"
            >
              <input v-model="role" type="radio" name="role" :value="r" class="mt-1 accent-navy" :disabled="!grantable.includes(r) || isSelf" />
              <span>
                <span class="block font-semibold">{{ roleInfo[r].label }}</span>
                <span class="block text-sm text-ink-muted">{{ roleInfo[r].text }}</span>
              </span>
            </label>
          </div>
          <p v-if="isSelf" class="hint">لا تستطيع تغيير صلاحيتك أنت.</p>
          <p v-if="fieldError('roles')" class="field-error"><CircleAlert :size="16" aria-hidden="true" />{{ fieldError('roles') }}</p>
        </fieldset>

        <fieldset v-if="!isSelf">
          <legend class="label">الحالة</legend>
          <div class="seg">
            <button type="button" :aria-pressed="form.status === 'active'" @click="form.status = 'active'">نشط</button>
            <button type="button" :aria-pressed="form.status === 'suspended'" @click="form.status = 'suspended'">موقوف</button>
          </div>
          <p class="hint">الموقوف لا يستطيع الدخول، وتبقى بياناته.</p>
        </fieldset>
      </form>
      <template #footer>
        <button type="button" class="btn btn-outline" @click="drawerOpen = false">إلغاء</button>
        <button type="submit" form="user-form" class="btn btn-primary min-w-28" :disabled="saving">{{ saving ? 'يحفظ…' : 'احفظ' }}</button>
      </template>
    </DrawerPanel>
  </section>
</template>
