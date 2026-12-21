import type { RouteRecordRaw } from 'vue-router'
import PublicLayout from './layouts/PublicLayout.vue'
import { inEditor } from './editing/bridge'

/**
 * Pages open to visitors on the live site. Every other public page keeps its URL and route name (so links
 * keep working) but shows the "under construction" view between the header and the footer.
 * Locally (`npm run dev`) every page is open, so work on them can go on. To open a page live, add its
 * route name here. Inside the dashboard's visual editor every page is open too, so editors can work on
 * pages before they go live.
 */
const openPages = new Set<string>(['home', 'contact'])
const allOpen = import.meta.env.DEV || inEditor

type Lazy = () => Promise<unknown>
const underConstruction: Lazy = () => import('./views/UnderConstructionView.vue')

/** The real page when it is open, the "under construction" view otherwise. */
const page = (name: string, component: Lazy) =>
  allOpen || openPages.has(name) ? component : underConstruction

/** Public website routes. Lazy-loaded so the CMS code never ships to visitors. */
export const publicRoutes: RouteRecordRaw[] = [
  {
    path: '/',
    component: PublicLayout,
    children: [
      { path: '', name: 'home', component: page('home', () => import('./views/HomeView.vue')) },
      { path: 'about', name: 'about', component: page('about', () => import('./views/AboutView.vue')) },
      { path: 'board', name: 'board', component: page('board', () => import('./views/BoardView.vue')) },
      {
        path: 'programs',
        name: 'programs',
        component: page('programs', () => import('./views/ProgramsView.vue')),
      },
      {
        path: 'services',
        name: 'services',
        component: page('services', () => import('./views/ServicesView.vue')),
      },
      {
        path: 'governance',
        name: 'governance',
        component: page('governance', () => import('./views/GovernanceView.vue')),
      },
      {
        path: 'governance/files',
        name: 'governance-files',
        component: page('governance-files', () => import('./views/GovernanceFilesView.vue')),
      },
      {
        path: 'volunteer',
        name: 'volunteer',
        component: page('volunteer', () => import('./views/VolunteerView.vue')),
      },
      { path: 'donate', name: 'donate', component: page('donate', () => import('./views/DonateView.vue')) },
      {
        path: 'contact',
        name: 'contact',
        component: page('contact', () => import('./views/ContactView.vue')),
      },
      {
        path: 'p/:slug',
        name: 'page',
        component: page('page', () => import('./views/PageView.vue')),
        props: true,
      },
      {
        // Design-system reference component. Not linked from the site.
        path: '_design',
        name: 'design-reference',
        component: page('design-reference', () => import('@/shared/design/DesignReference.vue')),
      },
      {
        path: ':pathMatch(.*)*',
        name: 'not-found',
        component: () => import('./views/NotFoundView.vue'),
      },
    ],
  },
]
