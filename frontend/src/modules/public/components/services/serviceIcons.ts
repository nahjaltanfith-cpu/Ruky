import { BookOpen, Briefcase, Gauge, Layers, Route } from 'lucide-vue-next'

/** One icon per service, in the order of `services` in content/site.ts. */
export const serviceIcons = [Layers, Route, Gauge, Briefcase, BookOpen]

export const num = (i: number) => String(i + 1).padStart(2, '0')
