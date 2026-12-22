import type { AuditLog } from '../types'

/** Arabic labels for the audit log: the log screen and «آخر النشاط» on the dashboard home. */
export const auditActions: Record<string, string> = {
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

export const isLogin = (log: AuditLog) => log.action.startsWith('log')

/** «محتوى الموقع: القيم» / «الإعدادات: contact.email» / «مستخدم #4». */
export function auditSubject(log: AuditLog): string {
  if (!log.subject_type || isLogin(log)) return ''
  const type = log.subject_type.split('\\').pop() ?? ''
  const name = subjects[type] ?? type
  const label = log.subject_label
  if (label) return `${name}: ${type === 'SiteSection' ? (sections[label] ?? label) : label}`
  return log.subject_id ? `${name} #${log.subject_id}` : name
}
