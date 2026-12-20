# Deployment

## Production: Hostinger (automatic)

Every push to `main` runs `.github/workflows/deploy.yml`:

1. **test** — backend tests + Pint, frontend type-check + unit tests.
2. **deploy** (only if tests pass) — builds `composer install --no-dev`
   and the Vite bundle, then over SSH:
   - `backend/` → `~/ruky-app` (outside the web root; `.env` and
     `storage/` on the server are never overwritten),
   - `frontend/dist` + `deploy/hostinger/public/{laravel.php,.htaccess}`
     → `~/domains/rhc.org.sa/public_html`,
   - `deploy/hostinger/post-deploy.sh`: migrations, role/settings seeders,
     `optimize`, `public_html/storage` symlink.

Single origin: the SPA and the API share `https://rhc.org.sa`
(`/api/*`, `/sanctum/*` → `laravel.php`), so no CORS or cross-site cookies.

| Where              | What                                                          |
|--------------------|---------------------------------------------------------------|
| GitHub secrets     | `HOSTINGER_SSH_KEY`, `HOSTINGER_KNOWN_HOSTS`, `HOSTINGER_SSH_HOST`, `HOSTINGER_SSH_PORT`, `HOSTINGER_SSH_USER` |
| Server             | `~/ruky-app/.env` (production secrets, mode 600, never in Git) |
| Hostinger SSH keys | `github-actions-ruky-deploy` (remove it to stop deploys)       |

Run a deploy by hand: GitHub → Actions → *Test & deploy to Hostinger* → Run workflow.

# Manual deployment checklist (other servers)

## Backend (`backend/`)

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env    # then edit
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force          # roles, settings, first super admin
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan event:cache
```

Required `.env` values in production:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.example.com
FRONTEND_URL=https://example.com
CORS_ALLOWED_ORIGINS=https://example.com
SANCTUM_STATEFUL_DOMAINS=example.com
SESSION_DOMAIN=.example.com
SESSION_SECURE_COOKIE=true
SESSION_ENCRYPT=true
HASH_DRIVER=argon2id
CACHE_STORE=redis
LOG_LEVEL=warning
```

After the first seed, remove `ADMIN_PASSWORD` from `.env`.

The web server document root must be `backend/public` only.

### Uploads must never execute

Apache: `storage/app/public/.htaccess` (shipped) disables PHP and scripts.
Nginx: add to the API server block:

```nginx
location ^~ /storage/ {
    location ~* \.(php\d?|phtml|phar|pl|py|cgi|sh|html?|svg|js)$ { deny all; }
    add_header X-Content-Type-Options "nosniff" always;
    add_header Content-Security-Policy "default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; sandbox" always;
    try_files $uri =404;
}
location ~ \.php$ {
    # only index.php is executed
    if ($uri !~ "^/index\.php$") { return 404; }
    # fastcgi_pass ...
}
```

## Frontend (`frontend/`)

```bash
npm ci
VITE_API_URL=https://api.example.com npm run build   # or empty if served on the same domain
```

Serve `dist/` with an SPA fallback to `index.html` and these headers:

```nginx
add_header Content-Security-Policy "default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' https://api.example.com data:; connect-src 'self' https://api.example.com; frame-ancestors 'none'; base-uri 'self'; form-action 'self'" always;
add_header X-Frame-Options "DENY" always;
add_header X-Content-Type-Options "nosniff" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
location / { try_files $uri $uri/ /index.html; }
```
