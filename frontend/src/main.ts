import './styles/main.css'
import { createApp } from 'vue'
import { createPinia } from 'pinia'

import App from './App.vue'
import router from './router'
import { setUnauthenticatedHandler } from './core/api/client'
import { useAuthStore } from './modules/admin/stores/auth'

// Mobile browser bar color: the brand navy, read from the tokens (index.html stays free of raw values).
const themeColor = document.createElement('meta')
themeColor.name = 'theme-color'
themeColor.content = getComputedStyle(document.documentElement).getPropertyValue('--color-navy').trim()
document.head.append(themeColor)

const app = createApp(App)

app.use(createPinia())
app.use(router)

// A 401 from any admin call (expired session) sends the user to login.
setUnauthenticatedHandler(() => {
  const route = router.currentRoute.value
  if (!route.path.startsWith('/admin') || route.name === 'admin.login') return

  useAuthStore().reset()
  void router.replace({ name: 'admin.login', query: { redirect: route.fullPath } })
})

app.mount('#app')
