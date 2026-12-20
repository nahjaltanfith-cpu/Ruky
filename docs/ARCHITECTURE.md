# Ruky CMS — Architecture

Two applications in one repository:

| Folder      | Stack                                                  | Role                                   |
|-------------|--------------------------------------------------------|----------------------------------------|
| `backend/`  | PHP 8.3+, Laravel 13, MySQL 8, Sanctum, HTMLPurifier, spatie/laravel-permission | REST API (public + admin)              |
| `frontend/` | Vue 3 (`<script setup lang="ts">`), TypeScript, Pinia, Vue Router, Axios | Public website + CMS dashboard (SPA)   |

> Laravel 11 is past its security-support window and Composer blocks it
> for known advisories, so the project runs on the current Laravel release.

## 1. Request flow

```
Browser ──► SPA (Vue) ──► /api/v1/public/*  (read-only, cached, throttled)
                     └──► /sanctum/csrf-cookie → /api/v1/auth/login  (session cookie)
                     └──► /api/v1/admin/*   (auth:sanctum + active + Policy per action)
```

Authentication is **Sanctum SPA mode**: an HttpOnly, encrypted session
cookie plus the `XSRF-TOKEN` → `X-XSRF-TOKEN` CSRF pair. No token is
stored in `localStorage`, so an XSS bug cannot steal a session token.

## 2. Backend layout (`backend/app`)

```
Enums/            ContentStatus, UserStatus, Role, Permission, AuditAction
DTOs/             readonly data objects passed from requests to services
Http/
  Controllers/Api/Public   thin, cached, read-only
  Controllers/Api/Admin    thin: authorize → service → resource
  Controllers/Api/Auth     login / me / logout
  Requests/{Auth,Admin,Public}   validation + authorize() + toData()
  Resources/Public         public JSON (no ids, statuses, internals)
  Resources/Admin          admin JSON (never disk paths or secrets)
  Middleware/              SecurityHeaders, EnsureUserIsActive
Models/           Eloquent models (#[Fillable] whitelists), Concerns/
Policies/         one policy per model (RBAC + ownership)
Services/
  Content/        PageService, PostService, CategoryService, SlugGenerator,
                  PublicContentCache, PublishDate
  Media/          MediaUploadService (secure upload pipeline)
  Security/       HtmlSanitizer, AuditLogger, AuditLogQuery
  Auth/           AuthService (login, lockout, session regeneration)
  SettingService, UserService, ContactMessageService
routes/api/{public,auth,admin}.php   registered in bootstrap/app.php
config/cms.php    CMS limits, cache TTLs, allowed upload types
```

## 3. Database schema (ERD)

```
users ──< posts >── categories (self-ref parent_id)
  │         │
  │         └── media (featured_media_id)
  ├──< pages ── media
  ├──< media (uploaded_by)
  ├──< audit_logs (user_id, morph: auditable)
  └──< model_has_roles >── roles ──< role_has_permissions >── permissions

settings (group, key) unique      contact_messages
```

| Table              | Key columns / indexes                                                                  | Soft delete |
|--------------------|----------------------------------------------------------------------------------------|-------------|
| users              | email unique, status idx                                                               | yes         |
| categories         | slug unique, parent_id FK (null on delete), (is_active, sort_order)                    | yes         |
| pages              | slug unique, author_id FK, featured_media_id FK, (status, published_at)                | yes         |
| posts              | slug unique, (status, published_at), (category_id, status, published_at), (is_featured, status, published_at), (author_id, status) | yes |
| media              | uuid unique, path unique, mime_type idx, (uploaded_by, created_at)                     | yes         |
| settings           | (group, key) unique, is_public idx                                                     | no          |
| contact_messages   | (read_at, created_at)                                                                  | yes         |
| audit_logs         | (user_id, created_at), (action, created_at), morph idx — append-only                   | no          |
| roles/permissions  | spatie/laravel-permission tables                                                       | —           |

All multi-step writes run inside `DB::transaction()`. Strict mode
(`Model::shouldBeStrict()`) is on outside production, so lazy loading
(N+1) and silently dropped attributes throw during development.

## 4. Roles and permissions (RBAC)

Defined in `app/Enums/Role.php` and `app/Enums/Permission.php`; synced to
the database by `RolesAndPermissionsSeeder` (idempotent).

| Permission            | super_admin | admin | editor | author |
|-----------------------|:-:|:-:|:-:|:-:|
| pages.*               | ✓ | ✓ | ✓ |   |
| posts.view / create   | ✓ | ✓ | ✓ | ✓ |
| posts.update/delete.own | ✓ | ✓ |   | ✓ |
| posts.update/delete.any | ✓ | ✓ | ✓ |   |
| posts.publish         | ✓ | ✓ | ✓ |   |
| categories.manage     | ✓ | ✓ | ✓ |   |
| media.view / upload   | ✓ | ✓ | ✓ | ✓ (own files only) |
| media.delete.any      | ✓ | ✓ | ✓ |   |
| messages.view         | ✓ | ✓ | ✓ |   |
| messages.delete       | ✓ | ✓ |   |   |
| settings.manage       | ✓ | ✓ |   |   |
| users.manage          | ✓ | ✓ |   |   |
| audit.view            | ✓ | ✓ |   |   |

Extra rules enforced in code:
- `super_admin` passes every check (`Gate::before`).
- Only a super admin can grant `admin`/`super_admin` or edit a super admin.
- Nobody can change their own roles, suspend themselves, or delete themselves.
- Authors only see and edit their own posts (listing is filtered too: no IDOR).
- Publishing requires `*.publish`, checked in the Form Request.

## 5. API endpoints

Public (`/api/v1/public`, throttle `public-api`, `Cache-Control` + ETag):

| Method | Path                 | Notes                              |
|--------|----------------------|------------------------------------|
| GET    | /settings            | only `is_public` settings          |
| GET    | /categories          | active tree                        |
| GET    | /categories/{slug}   |                                    |
| GET    | /posts               | `?category=&page=&per_page<=50`    |
| GET    | /posts/{slug}        | published and not scheduled        |
| GET    | /pages/{slug}        |                                    |
| POST   | /contact             | throttle 3/min + 20/day, honeypot  |

Auth (`/api/v1/auth`): `POST /login` (throttle 10/min/IP + 5 failures per
account → 15 min lockout), `GET /me`, `POST /logout`.

Admin (`/api/v1/admin`, `auth:sanctum` + `active`, throttle `admin-api`):
`pages`, `posts`, `categories`, `users` (full apiResource), `media`
(upload throttled 30/min), `GET|PUT settings`, `messages`
(index/show/destroy), `GET audit-logs`.

Errors: 401 / 403 / 404 / 419 / 422 / 429 come back as JSON; 5xx bodies
contain no stack trace when `APP_DEBUG=false`.

## 6. Security controls (OWASP Top 10)

| Risk                   | Control                                                                 |
|------------------------|-------------------------------------------------------------------------|
| Broken access control  | Policies on every action, ownership checks, filtered listings, `active` middleware |
| Cryptographic failures | Argon2id hashing, encrypted HttpOnly session cookie, HSTS on HTTPS      |
| Injection              | Eloquent/bindings only; LIKE input escaped; validated enums             |
| Stored XSS             | HTMLPurifier `cms` profile on save; DOMPurify on render (`SafeHtml.vue`), `v-html` nowhere else |
| Insecure design        | DTOs, no mass assignment of `author_id`, `status`, roles, file metadata |
| Misconfiguration       | Strict CORS list, security headers, `APP_DEBUG=false`, no unserialize from cache |
| Auth failures          | Rate limits, lockout, generic login errors, session regeneration, strong password policy (+ breached-password check in production) |
| File uploads           | Type read from bytes (finfo), extension from detected type, image decode check, UUID names, size + pixel limits, no SVG, no script execution in upload dir |
| Logging                | Append-only `audit_logs` for every CMS write and login event, secrets redacted |
| Open redirect (SPA)    | `safeRedirect()` accepts `/admin/...` paths only                        |

## 7. Caching

- `PublicContentCache` stores resolved JSON arrays (never PHP objects:
  `cache.serializable_classes = false` blocks gadget-chain attacks).
- Keys are versioned; any CMS write bumps the version **after commit**, so
  every public entry expires at once (works on any cache store).
- Public responses also send `Cache-Control: public, max-age` + ETag.
- Production: use Redis for `CACHE_STORE`.

## 8. Frontend layout (`frontend/src`)

```
core/
  api/client.ts      axios instance: cookies, XSRF, 419 retry, ApiError
  api/errors.ts      ApiError + status → kind mapping
  api/resource.ts    createResourceApi() CRUD factory
  types/api.ts       Paginated<T>, ResourceResponse<T>, ...
  utils/useAsync.ts  data/loading/error, drops stale responses
shared/
  components/        SafeHtml (the only v-html), PaginationBar
  composables/       usePageMeta (title + description)
modules/
  public/            api, types, composables, stores (site settings), layouts, views, routes
  admin/             api, types, stores/auth, composables (list/form), navigation,
                     layouts, views/<module>, routes
router/
  index.ts           admin routes + public routes
  guards.ts          auth / guest / permission guard, safeRedirect
  meta.ts            typed RouteMeta
```

The admin bundle is lazy-loaded, so public visitors never download CMS
code. `posts` is the reference admin module (list + create/edit); the
other modules have list screens and follow the same pattern.

**SEO:** the public site is a client-rendered SPA. `usePageMeta` sets the
title and description; for full crawler support, pre-render the public
routes or move the public site to SSR (Nuxt) against the same API.

**Visual design** is out of scope here: views contain structure only and
are styled through the design-system skill (`frontend-design-kit/`).
