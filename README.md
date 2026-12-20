# Ruky

Public website + CMS dashboard.

- `backend/` — Laravel 13 REST API (PHP 8.3+, MySQL 8)
- `frontend/` — Vue 3 + TypeScript SPA (public site and `/admin`)
- `docs/ARCHITECTURE.md` — schema, roles, endpoints, security controls
- `docs/DEPLOYMENT.md` — production checklist

## Local setup

```bash
# API
cd backend
composer install
cp .env.example .env && php artisan key:generate
# create the MySQL database `ruky_cms`, set ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
php artisan storage:link
php artisan serve                     # http://localhost:8000

# SPA
cd ../frontend
npm install
cp .env.example .env
npm run dev                           # http://localhost:5173 (proxies /api and /sanctum)
```

CMS: http://localhost:5173/admin

## Checks

```bash
cd backend && php artisan test && vendor/bin/pint --test
cd frontend && npm run type-check && npm run lint && npm run test:unit -- --run
```
