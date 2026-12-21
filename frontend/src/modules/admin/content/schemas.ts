import type { SectionKey } from '@/modules/public/content/sections'
import { tempPhotoUrl } from '@/shared/components/ui/tempPhoto'
import goalPhoto from '@/assets/goal/goal.webp'
import heroPerson from '@/assets/hero/hero-person.webp'
import { shortId } from '../lib/media'

/**
 * What the dashboard edits, and where it shows on the site.
 *
 *  - `sectionFields`: the fields of each editable section, with labels that say where they appear.
 *    Field keys and limits mirror backend App\Enums\SiteSectionKey::rules() (the server checks again).
 *    Fields the site does not show yet are not offered (they are kept as they are when saving).
 *  - `sitePages`: the site's pages in menu order, each with its parts in the order a visitor sees them.
 *    A part (block) edits some fields of one section; the same section may appear on several pages.
 */

interface Base {
  key: string
  label: string
  hint?: string
}

/**
 * What the site shows while an image field is empty, so the dashboard can show the same picture:
 * `default` is a bundled photo that stays until one is uploaded; `temp` is a temporary stock photo
 * (TempImage) that should be replaced by a real one. `photos` gets the field's path (items.2.images)
 * and returns the picture(s) in site order, computed exactly as the site does.
 */
export interface ImageFallback {
  kind: 'default' | 'temp'
  photos: (path: string) => string[]
}
const fixed = (url: string): ImageFallback['photos'] => () => [url]
/** The list index in a path such as items.2.image. */
const itemIndex = (path: string) => Number(path.split('.').at(-2) ?? 0)
export type Field =
  | (Base & { type: 'text'; max: number; optional?: boolean })
  | (Base & { type: 'textarea'; max: number; optional?: boolean; rows?: number })
  | (Base & { type: 'image'; fallback?: ImageFallback })
  | (Base & { type: 'gallery'; max: number; fallback?: ImageFallback })
  /** `imageKey`: where an uploaded icon picture goes; without it, only the icon set is offered. */
  | (Base & { type: 'icon'; imageKey?: string })
  | (Base & { type: 'link' })
  | (Base & { type: 'strings'; min?: number; max: number; itemMax: number; addLabel: string; itemLabel: string })
  | (Base & {
      type: 'items'
      /** One item, for buttons and messages: «قيمة», «برنامج». */
      singular: string
      min?: number
      max: number
      /** Fixed count: no add or delete (goals, paths). */
      fixed?: boolean
      /** The item field shown in its collapsed header. */
      titleKey: string
      fields: Field[]
      blank?: () => Record<string, unknown>
    })

const pageTitle: Field = { type: 'text', key: 'page_title', label: 'عنوان الصفحة', hint: 'العنوان الكبير أعلى الصفحة.', max: 80 }
const pageLead: Field = {
  type: 'textarea',
  key: 'page_lead',
  label: 'السطر تحت العنوان',
  max: 400,
  optional: true,
  rows: 2,
}

export const sectionFields: Record<SectionKey, Field[]> = {
  identity: [
    { type: 'textarea', key: 'vision', label: 'رؤيتنا', hint: 'تظهر في الرئيسية وفي صفحة «من نحن».', max: 1000, rows: 3 },
    { type: 'textarea', key: 'mission', label: 'رسالتنا (النص الكامل)', hint: 'يظهر في الرئيسية.', max: 1500, rows: 5 },
    {
      type: 'textarea',
      key: 'mission_short',
      label: 'رسالتنا (النص المختصر)',
      hint: 'يظهر في البطاقة الداكنة بصفحة «من نحن».',
      max: 1000,
      rows: 4,
    },
    { type: 'textarea', key: 'aim', label: 'هدفنا', hint: 'البطاقة الثالثة في صفحة «من نحن».', max: 600, rows: 3 },
  ],
  about: [
    {
      type: 'textarea',
      key: 'home_lead',
      label: 'التعريف تحت «من نحن»',
      hint: 'سطران أو ثلاثة عن الجمعية، تحت العنوان في الرئيسية.',
      max: 400,
      rows: 3,
    },
    {
      type: 'image',
      key: 'hero_image',
      label: 'صورة الواجهة',
      hint: 'الصورة المفرّغة في أعلى الرئيسية: PNG بخلفية شفافة، طولية. بدون صور نساء (قاعدة الموقع).',
      fallback: { kind: 'default', photos: fixed(heroPerson) },
    },
    {
      type: 'image',
      key: 'hero_bg_image',
      label: 'خلفية الواجهة',
      hint: 'الصورة العريضة خلف الواجهة، تحت طبقة كحلية. صورة قاعة أو مكتب بدون أشخاص.',
      // HomeHero: <SiteImage label="قاعة تدريب" bare>
      fallback: { kind: 'temp', photos: fixed(tempPhotoUrl('قاعة تدريب')) },
    },
    {
      type: 'image',
      key: 'home_image',
      label: 'الصورة بجانب «من نحن»',
      hint: 'صورة طولية. بدون صور نساء (قاعدة الموقع).',
      // HomeView: <SiteImage label="قاعة اجتماعات" kind="place" :index="0">
      fallback: { kind: 'temp', photos: fixed(tempPhotoUrl('قاعة اجتماعات', 'place', 0)) },
    },
    pageTitle,
    pageLead,
    {
      type: 'image',
      key: 'mission_image',
      label: 'الصورة خلف بطاقة «رسالتنا»',
      hint: 'تظهر تحت طبقة داكنة، فاختر صورة هادئة.',
      // AboutView: <SiteImage label="فريق الجمعية في ورشة عمل">
      fallback: { kind: 'temp', photos: fixed(tempPhotoUrl('فريق الجمعية في ورشة عمل')) },
    },
    {
      type: 'text',
      key: 'values_lead',
      label: 'السطر تحت «قيمنا المؤسسية»',
      hint: 'في صفحة «من نحن». إذا تغيّر عدد القيم، عدّل الرقم في هذا السطر.',
      max: 200,
      optional: true,
    },
    {
      type: 'items',
      key: 'highlights',
      label: 'أرقام وإنجازات',
      hint: 'شريط أرقام في صفحة «من نحن». لا يظهر حتى تضيف رقمًا، ولا تُدخل أرقامًا تقديرية.',
      singular: 'رقم',
      max: 6,
      titleKey: 'label',
      fields: [
        { type: 'text', key: 'value', label: 'الرقم', hint: 'مثل: 120 أو 95%', max: 20 },
        { type: 'text', key: 'label', label: 'ماذا يعني الرقم', hint: 'مثل: متدربًا أنهوا البرنامج', max: 80 },
      ],
      blank: () => ({ value: '', label: '' }),
    },
  ],
  values: [
    {
      type: 'items',
      key: 'items',
      label: 'القيم',
      hint: 'تُرقَّم تلقائيًا (01، 02 …). حتى خمس قيم في صف واحد، وما زاد ينتقل إلى صف جديد متوازن.',
      singular: 'قيمة',
      min: 1,
      max: 12,
      titleKey: 'title',
      fields: [
        { type: 'text', key: 'title', label: 'اسم القيمة', max: 60 },
        { type: 'textarea', key: 'text', label: 'شرح القيمة', hint: 'جملة واحدة قصيرة.', max: 300, rows: 2 },
      ],
      blank: () => ({ title: '', text: '' }),
    },
  ],
  goals: [
    {
      type: 'items',
      key: 'items',
      label: 'الأهداف الخمسة',
      hint: 'عددها ثابت (خمسة) ليبقى تصميم القسم متوازنًا. الأول بالبرتقالي والأخير بالكحلي.',
      singular: 'هدف',
      max: 5,
      fixed: true,
      titleKey: 'title',
      fields: [
        { type: 'text', key: 'title', label: 'عنوان الهدف', max: 80 },
        { type: 'icon', key: 'icon', imageKey: 'icon_image', label: 'الأيقونة' },
        { type: 'textarea', key: 'text', label: 'شرح الهدف', max: 500, rows: 3 },
      ],
    },
    {
      type: 'image',
      key: 'image',
      label: 'صورة القسم',
      hint: 'تظهر خلف الأهداف على الشاشات الكبيرة، وفوقها على الجوال.',
      fallback: { kind: 'default', photos: fixed(goalPhoto) },
    },
  ],
  paths: [
    {
      type: 'items',
      key: 'items',
      label: 'المساران',
      singular: 'مسار',
      max: 2,
      fixed: true,
      titleKey: 'label',
      fields: [
        { type: 'text', key: 'label', label: 'اسم المسار', hint: 'مثل: للأفراد', max: 40 },
        { type: 'textarea', key: 'text', label: 'وصف المسار', max: 400, rows: 3 },
        {
          type: 'strings',
          key: 'includes',
          label: 'ما يشمله المسار',
          hint: 'كل بند سطر بعلامة صح. رتّبها بالأسهم أو بالسحب.',
          min: 1,
          max: 10,
          itemMax: 120,
          addLabel: 'أضف بندًا',
          itemLabel: 'البند',
        },
        { type: 'text', key: 'cta_label', label: 'نص الزر', max: 40 },
        { type: 'link', key: 'cta_link', label: 'وجهة الزر' },
      ],
    },
  ],
  programs: [
    pageTitle,
    pageLead,
    {
      type: 'items',
      key: 'items',
      label: 'البرامج',
      hint: 'تظهر في الرئيسية وفي صفحة البرامج بنفس الترتيب. تتوزع البطاقات تلقائيًا حسب العدد.',
      singular: 'برنامج',
      min: 1,
      max: 12,
      titleKey: 'title',
      fields: [
        { type: 'text', key: 'title', label: 'اسم البرنامج', max: 80 },
        {
          type: 'textarea',
          key: 'summary',
          label: 'نبذة البرنامج',
          hint: 'تظهر في بطاقة الرئيسية وفي صفحة البرامج.',
          max: 500,
          rows: 3,
        },
        {
          type: 'strings',
          key: 'points',
          label: 'نقاط البرنامج',
          hint: 'تظهر تحت النبذة في صفحة البرامج.',
          max: 8,
          itemMax: 160,
          addLabel: 'أضف نقطة',
          itemLabel: 'النقطة',
        },
        {
          type: 'image',
          key: 'image',
          label: 'صورة البرنامج',
          hint: 'صورة واحدة تظهر في بطاقة البرنامج بالرئيسية وفي صفحة البرامج. بدون صور نساء.',
          // HomeView and ProgramsCollage: <SiteImage kind="place" :index="i + 1"> for program i.
          fallback: { kind: 'temp', photos: (path) => [tempPhotoUrl('', 'place', itemIndex(path) + 1)] },
        },
        {
          type: 'text',
          key: 'image_alt',
          label: 'وصف الصورة',
          hint: 'جملة قصيرة تقرؤها برامج القراءة لمن لا يرى الصور.',
          max: 120,
          optional: true,
        },
        { type: 'text', key: 'cta_label', label: 'نص زر التسجيل', hint: 'في صفحة البرامج.', max: 40 },
      ],
      blank: () => ({
        slug: shortId('program'),
        title: '',
        audience: null,
        summary: '',
        points: [],
        tags: [],
        image: null,
        image_alt: null,
        cta_label: 'سجّل اهتمامك',
      }),
    },
  ],
  services: [
    pageTitle,
    pageLead,
    {
      type: 'items',
      key: 'items',
      label: 'الخدمات',
      singular: 'خدمة',
      min: 1,
      max: 12,
      titleKey: 'title',
      fields: [
        { type: 'text', key: 'title', label: 'اسم الخدمة', max: 80 },
        { type: 'icon', key: 'icon', imageKey: 'icon_image', label: 'الأيقونة' },
        { type: 'textarea', key: 'text', label: 'وصف الخدمة', max: 400, rows: 2 },
        {
          type: 'strings',
          key: 'tags',
          label: 'الكلمات المفتاحية',
          hint: 'الأولى تظهر فوق اسم الخدمة، والباقي في طرف البطاقة.',
          max: 5,
          itemMax: 40,
          addLabel: 'أضف كلمة',
          itemLabel: 'الكلمة',
        },
      ],
      blank: () => ({ title: '', text: '', tags: [], icon: 'briefcase', icon_image: null }),
    },
  ],
  governance: [pageTitle, pageLead],
}

export interface Block {
  /** Unique within its page. */
  id: string
  section: SectionKey
  label: string
  /** Where it shows, in one line. */
  note?: string
  /** Keys of `sectionFields[section]` this part edits. */
  fields: string[]
  /** A part managed on its own screen (the governance file manager). */
  manager?: { route: string; label: string }
}

export interface SitePage {
  key: string
  label: string
  description: string
  /** Path on the public site. */
  path: string
  blocks: Block[]
}

export const sitePages: SitePage[] = [
  {
    key: 'home',
    label: 'الصفحة الرئيسية',
    description: 'أجزاء الصفحة الرئيسية بترتيب ظهورها للزائر.',
    path: '/',
    blocks: [
      { id: 'hero', section: 'about', label: 'الواجهة', note: 'الصورة المفرّغة وخلفيتها أعلى الصفحة.', fields: ['hero_image', 'hero_bg_image'] },
      { id: 'about', section: 'about', label: 'من نحن', note: 'التعريف والصورة بجانبه.', fields: ['home_lead', 'home_image'] },
      { id: 'identity', section: 'identity', label: 'رؤيتنا ورسالتنا', note: 'تحت التعريف مباشرة.', fields: ['vision', 'mission'] },
      { id: 'values', section: 'values', label: 'قيمنا المؤسسية', note: 'الشريط الكحلي المرقّم.', fields: ['items'] },
      { id: 'goals', section: 'goals', label: 'أهدافنا الاستراتيجية', note: 'خمسة أهداف فوق صورة.', fields: ['items', 'image'] },
      { id: 'paths', section: 'paths', label: 'مسارك معنا', note: 'بطاقتا «للأفراد» و«للجهات».', fields: ['items'] },
      { id: 'programs', section: 'programs', label: 'برامجنا التدريبية', note: 'نفس برامج صفحة البرامج.', fields: ['items'] },
    ],
  },
  {
    key: 'about',
    label: 'من نحن',
    description: 'صفحة التعريف بالجمعية.',
    path: '/about',
    blocks: [
      { id: 'head', section: 'about', label: 'رأس الصفحة', fields: ['page_title', 'page_lead'] },
      {
        id: 'identity',
        section: 'identity',
        label: 'رؤيتنا ورسالتنا وهدفنا',
        note: 'البطاقات الثلاث أعلى الصفحة.',
        fields: ['vision', 'mission_short', 'aim'],
      },
      { id: 'mission-image', section: 'about', label: 'صورة بطاقة «رسالتنا»', fields: ['mission_image'] },
      { id: 'highlights', section: 'about', label: 'أرقام وإنجازات', note: 'مخفي حتى تضيف رقمًا.', fields: ['highlights'] },
      { id: 'values-lead', section: 'about', label: 'السطر تحت «قيمنا المؤسسية»', fields: ['values_lead'] },
      { id: 'values', section: 'values', label: 'قيمنا المؤسسية', note: 'نفس القيم في الرئيسية.', fields: ['items'] },
    ],
  },
  {
    key: 'programs',
    label: 'البرامج التدريبية',
    description: 'صفحة البرامج: نبذة كل برنامج ونقاطه وصوره.',
    path: '/programs',
    blocks: [
      { id: 'head', section: 'programs', label: 'رأس الصفحة', fields: ['page_title', 'page_lead'] },
      { id: 'programs', section: 'programs', label: 'البرامج', note: 'تظهر أيضًا في الرئيسية.', fields: ['items'] },
    ],
  },
  {
    key: 'services',
    label: 'الاستشارات والخدمات',
    description: 'صفحة الخدمات الاستشارية للجهات.',
    path: '/services',
    blocks: [
      { id: 'head', section: 'services', label: 'رأس الصفحة', fields: ['page_title', 'page_lead'] },
      { id: 'services', section: 'services', label: 'الخدمات', note: 'بطاقة لكل خدمة.', fields: ['items'] },
    ],
  },
  {
    key: 'governance',
    label: 'ملفات الحوكمة',
    description: 'مجلدات الوثائق الرسمية وملفاتها.',
    path: '/governance/files',
    blocks: [
      { id: 'head', section: 'governance', label: 'رأس الصفحة', fields: ['page_title', 'page_lead'] },
      {
        id: 'folders',
        section: 'governance',
        label: 'المجلدات والملفات',
        note: 'الترخيص، واللوائح، والتقارير المالية…',
        fields: [],
        manager: { route: 'admin.governance', label: 'افتح مدير الملفات' },
      },
    ],
  },
]

export function sitePage(key: string): SitePage | undefined {
  return sitePages.find((p) => p.key === key)
}

/** The fields a block edits, in the block's order. */
export function blockFields(block: Block): Field[] {
  const all = sectionFields[block.section]
  return block.fields.map((k) => all.find((f) => f.key === k)).filter((f): f is Field => !!f)
}

/** Destinations offered for buttons (the CMS also accepts an https:// address). */
export const linkTargets = [
  { value: '/programs', label: 'صفحة البرامج التدريبية' },
  { value: '/contact?type=program', label: 'التسجيل في برنامج' },
  { value: '/contact?type=partnership', label: 'طلب شراكة توظيف أو احتضان' },
  { value: '/contact?type=consultation', label: 'طلب استشارة' },
  { value: '/contact', label: 'تواصل معنا' },
  { value: '/services', label: 'صفحة الاستشارات والخدمات' },
  { value: '/about', label: 'صفحة من نحن' },
  { value: '/volunteer', label: 'صفحة التطوع' },
  { value: '/donate', label: 'صفحة الدعم والتبرع' },
]
