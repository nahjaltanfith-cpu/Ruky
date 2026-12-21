/**
 * Static site content that is not edited in the CMS yet. The parts the CMS edits (vision, mission, about,
 * values, goals, paths, programs, services, governance files) live in content/site-sections.json and the
 * database: see content/sections.ts. Square brackets mark data the association must supply:
 * never replace them with made-up names, numbers or links.
 */

export const org = {
  name: 'جمعية رُقي لتمكين رأس المال البشري',
  short: 'رُقي',
  tagline: 'نمكّن الكفاءات الوطنية بمهارات سوق العمل، مهارةً بعد مهارة.',
  phone: '+966 12 345 6789',
  email: 'info@rhc.org.sa',
  address: '[المدينة]، المملكة العربية السعودية',
  /** Source: the NCNP licence certificate (public/docs/ruqi-licence.pdf). */
  licence: '1000922500',
  licenceDate: '30-11-2026',
  licenceValidUntil: '30-11-2031',
  supervisor: 'وزارة الموارد البشرية والتنمية الاجتماعية',
}

/** Public documents served from frontend/public/docs (only files the user cleared for publishing). */
export const docs = {
  licence: `${import.meta.env.BASE_URL}docs/ruqi-licence.pdf`,
  bylaws: `${import.meta.env.BASE_URL}docs/ruqi-bylaws.pdf`,
}

/** Social accounts. Leave href empty until the association supplies the real link (the icon shows, inactive). */
export const social = [
  { network: 'x', label: 'إكس (تويتر)', href: '' },
  { network: 'linkedin', label: 'لينكدإن', href: '' },
  { network: 'instagram', label: 'إنستغرام', href: '' },
  { network: 'youtube', label: 'يوتيوب', href: '' },
] as const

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

export const partnershipSteps = [
  { title: 'تواصل معنا', text: 'أخبرنا عن جهتك وعن الأدوار أو المهارات التي تحتاجها.' },
  { title: 'نصمّم البرنامج', text: 'نبني معك مسارًا تدريبيًا مبنيًا على أطر جدارات واضحة.' },
  { title: 'ننفّذ ونقيس', text: 'نتابع المتدربين خلال البرنامج ونقيس الجاهزية في نهايته.' },
]

/**
 * Board, first term (4 years from 20/06/1448 AH). Names and roles only, as written in the NCNP board
 * formation letter. Never add national ID numbers, and never publish that letter (user rule).
 */
export const board = [
  { name: 'عبدالرحمن محمد احمد الرفاعي', role: 'رئيس مجلس الإدارة' },
  { name: 'سليمان عبدالرحمن سليمان ال الشيخ', role: 'نائب رئيس مجلس الإدارة' },
  { name: 'عبدالرحمن سمير عمر باسهل', role: 'عضو مجلس الإدارة' },
  { name: 'خالد بن عبدالفتاح بن عبدالحميد باي', role: 'عضو مجلس الإدارة' },
  { name: 'أسامه يوسف غنام الحربي', role: 'عضو مجلس الإدارة' },
]

export const chairmanMessage =
  '[كلمة رئيس مجلس الإدارة: فقرة قصيرة عن سبب تأسيس الجمعية وما تسعى إليه خلال السنوات القادمة.]'

export const governanceDocs: { title: string; group: string; href?: string }[] = [
  { title: 'شهادة ترخيص الجمعية', group: 'الترخيص', href: docs.licence },
  { title: 'اللائحة الأساسية للجمعية', group: 'اللوائح', href: docs.bylaws },
  { title: 'الهيكل التنظيمي', group: 'اللوائح' },
  { title: 'سياسة تعارض المصالح', group: 'السياسات' },
  { title: 'سياسة الإبلاغ عن المخالفات', group: 'السياسات' },
  { title: 'سياسة الخصوصية وحماية البيانات', group: 'السياسات' },
  { title: 'التقرير السنوي', group: 'التقارير' },
  { title: 'القوائم المالية المدققة', group: 'التقارير' },
]

export const governanceFaq = [
  { q: 'هل الجمعية مسجلة رسميًا؟', a: `نعم، الجمعية مسجلة لدى المركز الوطني لتنمية القطاع غير الربحي برقم ترخيص ${org.licence}، تحت إشراف ${org.supervisor}، والترخيص ساري حتى ${org.licenceValidUntil}.` },
  { q: 'كيف أطلع على القوائم المالية؟', a: 'تُنشر القوائم المالية المدققة في هذه الصفحة بعد اعتمادها من الجمعية العمومية.' },
  { q: 'من يتولى إدارة الجمعية والإشراف عليها؟', a: `يدير الجمعية مجلس إدارة منتخب من الجمعية العمومية وفق اللائحة الأساسية، وتعمل تحت إشراف ${org.supervisor}.` },
]

export const volunteerAreas = [
  { title: 'الإرشاد المهني', text: 'شارك خبرتك في الموارد البشرية مع المتدربين والخريجين.' },
  { title: 'تقديم ورش العمل', text: 'قدّم ورشة قصيرة في مجال تخصصك ضمن برامج الجمعية.' },
  { title: 'تنظيم الفعاليات', text: 'ساعد في تنظيم الملتقيات والبرامج التوعوية.' },
  { title: 'الدعم الإداري والتقني', text: 'ساهم في التصميم أو التقنية أو المحتوى أو التنظيم الإداري.' },
]

export const volunteerFaq = [
  { q: 'من يمكنه التطوع؟', a: 'كل من لديه خبرة أو رغبة في دعم تمكين الكفاءات الوطنية، من الطلاب إلى أصحاب الخبرة.' },
  { q: 'كم ساعة يتطلب التطوع؟', a: 'تختلف حسب الفرصة، ونتفق معك على وقت يناسبك قبل البدء.' },
  { q: 'هل أحصل على شهادة تطوع؟', a: 'نعم، تُصدر شهادة بالساعات التطوعية المعتمدة بعد إتمام الفرصة.' },
]

export const supportWays = [
  {
    title: 'دعم برنامج تدريبي',
    text: 'موّل مقاعد تدريبية لخريجين وباحثين عن عمل في أحد برامج الجمعية.',
  },
  {
    title: 'شراكة مؤسسية',
    text: 'كن شريكًا في تصميم البرامج واستضافة المتدربين، أو في رعاية مبادرة كاملة.',
  },
  {
    title: 'تبرع عام',
    text: 'يُصرف في البرامج التي تحتاجها الجمعية أكثر، وتُعلن أوجه الصرف في التقرير السنوي.',
  },
]

export const bank = {
  bankName: '[اسم البنك]',
  accountName: org.name,
  iban: '[رقم الآيبان]',
}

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
