import type { RouteRecordRaw } from 'vue-router'

/** CMS routes under /admin, lazy-loaded into their own chunks. */
export const adminRoutes: RouteRecordRaw[] = [
  {
    path: '/admin/login',
    name: 'admin.login',
    component: () => import('./views/LoginView.vue'),
    meta: { guestOnly: true },
  },
  {
    path: '/admin',
    component: () => import('./layouts/AdminLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', name: 'admin.dashboard', component: () => import('./views/DashboardView.vue') },
      {
        path: 'posts',
        name: 'admin.posts',
        component: () => import('./views/posts/PostListView.vue'),
        meta: { permissions: ['posts.view'] },
      },
      {
        path: 'posts/new',
        name: 'admin.posts.create',
        component: () => import('./views/posts/PostEditView.vue'),
        meta: { permissions: ['posts.create'] },
      },
      {
        path: 'posts/:id(\\d+)',
        name: 'admin.posts.edit',
        component: () => import('./views/posts/PostEditView.vue'),
        props: true,
        meta: { permissions: ['posts.update.own', 'posts.update.any'] },
      },
      {
        path: 'pages',
        name: 'admin.pages',
        component: () => import('./views/pages/PageListView.vue'),
        meta: { permissions: ['pages.view'] },
      },
      {
        path: 'categories',
        name: 'admin.categories',
        component: () => import('./views/categories/CategoryListView.vue'),
        meta: { permissions: ['categories.manage'] },
      },
      {
        path: 'media',
        name: 'admin.media',
        component: () => import('./views/media/MediaLibraryView.vue'),
        meta: { permissions: ['media.view'] },
      },
      {
        path: 'messages',
        name: 'admin.messages',
        component: () => import('./views/messages/MessageListView.vue'),
        meta: { permissions: ['messages.view'] },
      },
      {
        path: 'users',
        name: 'admin.users',
        component: () => import('./views/users/UserListView.vue'),
        meta: { permissions: ['users.manage'] },
      },
      {
        path: 'settings',
        name: 'admin.settings',
        component: () => import('./views/settings/SettingsView.vue'),
        meta: { permissions: ['settings.manage'] },
      },
      {
        path: 'audit-logs',
        name: 'admin.audit',
        component: () => import('./views/audit/AuditLogView.vue'),
        meta: { permissions: ['audit.view'] },
      },
      {
        path: 'forbidden',
        name: 'admin.forbidden',
        component: () => import('./views/ForbiddenView.vue'),
      },
    ],
  },
]
