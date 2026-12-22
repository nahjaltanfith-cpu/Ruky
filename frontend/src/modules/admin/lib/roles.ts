import type { RoleName } from '../types'

/** Arabic names of the roles, as the dashboard shows them (header user menu, «حسابي»). */
export const roleLabels: Record<RoleName, string> = {
  super_admin: 'المدير العام',
  admin: 'مدير',
  editor: 'محرّر المحتوى',
  author: 'كاتب',
}

export const roleLabel = (roles: readonly RoleName[] | undefined): string =>
  (roles ?? []).map((r) => roleLabels[r] ?? r).join('، ')
