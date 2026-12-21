import { fileURLToPath, URL } from 'node:url'

import { defineConfig, loadEnv, type Plugin } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'
import vueDevTools from 'vite-plugin-vue-devtools'

/**
 * Preload the fonts most text uses (heading font, body regular and bold), so they arrive with the page.
 * Without it the page first paints in a fallback font and jumps when the real one lands (CLS).
 * The file names carry a build hash, so the tags are added to the built index.html here.
 */
function preloadFonts(): Plugin {
  const wanted = /^assets\/(Alexandria-Variable|IBMPlexSansArabic-(Regular|Bold))-[\w-]+\.woff2$/
  return {
    name: 'ruqi-preload-fonts',
    apply: 'build',
    transformIndexHtml: {
      order: 'post',
      handler(_html, ctx) {
        return Object.keys(ctx.bundle ?? {})
          .filter((file) => wanted.test(file))
          .map((file) => ({
            tag: 'link',
            attrs: { rel: 'preload', href: `/${file}`, as: 'font', type: 'font/woff2', crossorigin: '' },
            injectTo: 'head' as const,
          }))
      },
    },
  }
}

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  const backend = env.BACKEND_URL || 'http://localhost:8000'

  return {
    plugins: [vue(), tailwindcss(), vueDevTools(), preloadFonts()],
    resolve: {
      alias: {
        '@': fileURLToPath(new URL('./src', import.meta.url)),
      },
    },
    server: {
      // Same-origin in development: the session and XSRF cookies just work.
      proxy: {
        '/api': { target: backend, changeOrigin: false },
        '/sanctum': { target: backend, changeOrigin: false },
        // CMS uploads are stored as site-relative paths (/storage/media/...), as in production.
        '/storage': { target: backend, changeOrigin: false },
      },
    },
    build: {
      sourcemap: false,
    },
  }
})
