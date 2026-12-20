import type { RouteRecordRaw } from 'vue-router'
import PublicLayout from './layouts/PublicLayout.vue'

/** Public website routes. Lazy-loaded so the CMS code never ships to visitors. */
export const publicRoutes: RouteRecordRaw[] = [
  {
    path: '/',
    component: PublicLayout,
    children: [
      { path: '', name: 'home', component: () => import('./views/HomeView.vue') },
      { path: 'posts', name: 'posts', component: () => import('./views/PostListView.vue') },
      {
        path: 'posts/:slug',
        name: 'post',
        component: () => import('./views/PostDetailView.vue'),
        props: true,
      },
      { path: 'contact', name: 'contact', component: () => import('./views/ContactView.vue') },
      {
        path: 'p/:slug',
        name: 'page',
        component: () => import('./views/PageView.vue'),
        props: true,
      },
      {
        path: ':pathMatch(.*)*',
        name: 'not-found',
        component: () => import('./views/NotFoundView.vue'),
      },
    ],
  },
]
