/**
 * Fixed parts of the site that are not content: the association's name, the menu and the contact
 * request types (their values drive the ?type= links). Everything visitors read is edited in the
 * dashboard: content/site-sections.json and the database (see content/sections.ts); contact details and
 * social links come from the dashboard's Settings.
 */

export const org = {
  name: 'جمعية رُقي لتمكين رأس المال البشري',
  short: 'رُقي',
  /** The dashboard login only; the site's footer line is edited in the dashboard (identity.tagline). */
  tagline: 'نمكّن الكفاءات الوطنية بمهارات سوق العمل، مهارةً بعد مهارة.',
  /** Shown until an address is set in the dashboard's Settings. */
  email: 'info@rhc.org.sa',
}

type NavLink = { label: string; to: { name: string } }
/** `children` turns an item into a small menu (header) / sub-links (mobile menu). */
export const nav: (NavLink & { children?: NavLink[] })[] = [
  { label: 'الرئيسية', to: { name: 'home' } },
  { label: 'من نحن', to: { name: 'about' } },
  { label: 'البرامج', to: { name: 'programs' } },
  { label: 'الاستشارات', to: { name: 'services' } },
  {
    label: 'الحوكمة',
    to: { name: 'governance' },
    children: [
      { label: 'اللائحة الأساسية', to: { name: 'governance' } },
      { label: 'ملفات الحوكمة', to: { name: 'governance-files' } },
    ],
  },
  { label: 'التطوع', to: { name: 'volunteer' } },
  { label: 'تواصل معنا', to: { name: 'contact' } },
]

export const requestTypes = [
  { value: 'general', label: 'استفسار عام' },
  { value: 'program', label: 'التسجيل في برنامج' },
  { value: 'consultation', label: 'طلب استشارة' },
  { value: 'partnership', label: 'شراكة توظيف أو احتضان' },
  { value: 'membership', label: 'العضوية' },
  { value: 'volunteer', label: 'التطوع' },
  { value: 'support', label: 'الدعم والتبرع' },
  { value: 'report', label: 'بلاغ' },
] as const
