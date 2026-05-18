# Momentos

A private photo management web app. Users must log in to access, upload, and manage images. Features include albums, favorites, sharing, search, image previews, and a detail page per image.

---

## Tech Stack

| Layer | Choice |
|---|---|
| Frontend | Vue 3 + Vite (SPA) |
| Backend | Laravel 11 (PHP REST API) |
| Database | PostgreSQL (DigitalOcean Managed Database) |
| File Storage | DigitalOcean Spaces (S3-compatible) |
| Authentication | Magic link via email (no passwords) |
| Deployment | DigitalOcean App Platform |
| Styling | Tailwind CSS v4 |
| State management | Pinia |
| HTTP client | Native `fetch` wrapper (no Axios) |

---

## Repo Structure

```
momentos/
  api/        Laravel 11 PHP backend (REST API)
  ui/         Vue 3 + Vite SPA (frontend)
  CLAUDE.md   This file
  .gitignore
```

---

## Local Dev Setup

### Prerequisites
- PHP 8.3+, Composer
- Node 20+, npm
- PostgreSQL (local or Docker)

### Backend (api/)

```bash
cd api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve          # runs on http://localhost:8000
```

### Frontend (ui/)

```bash
cd ui
npm install
npm run dev                # runs on http://localhost:5173, proxies /api → localhost:8000
```

---

## Environment Variables

### api/.env (key variables)

| Variable | Description |
|---|---|
| `APP_URL` | Backend base URL (e.g. `http://localhost:8000`) |
| `FRONTEND_URL` | SPA origin for CORS and magic link redirects |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | PostgreSQL credentials |
| `FILESYSTEM_DISK` | `local` for dev, `spaces` for production |
| `SPACES_KEY` | DigitalOcean Spaces access key |
| `SPACES_SECRET` | DigitalOcean Spaces secret |
| `SPACES_REGION` | e.g. `nyc3` |
| `SPACES_BUCKET` | Bucket name |
| `SPACES_CDN_URL` | CDN endpoint for serving images |
| `MAIL_MAILER` | `resend` (production) or `log` (dev) |
| `MAIL_FROM_ADDRESS` | Sender address for magic link emails |
| `RESEND_API_KEY` | Resend API key |
| `SANCTUM_STATEFUL_DOMAINS` | SPA domain(s) for cookie auth |
| `SESSION_DOMAIN` | Cookie domain (e.g. `.momentos.app`) |

### ui/.env

| Variable | Description |
|---|---|
| `VITE_API_URL` | Backend API base URL (e.g. `http://localhost:8000`) |

---

## Database

```bash
# Run all migrations
php artisan migrate

# Fresh migration with seed data (dev only)
php artisan migrate:fresh --seed
```

Tables: `users`, `magic_links`, `images`, `albums`, `album_image`, `shares`.

---

## Storage

- **Local dev**: `FILESYSTEM_DISK=local` — files stored in `api/storage/app/`
- **Production**: `FILESYSTEM_DISK=spaces` — files in DigitalOcean Spaces
- Originals: `originals/{user_id}/{uuid}.{ext}`
- Thumbnails: `thumbnails/{user_id}/{uuid}.jpg` (max 800px)

---

## Authentication

Magic link flow (no passwords):
1. User submits email → `POST /api/auth/magic-link`
2. Laravel generates a signed token, stores it in `magic_links`, sends email
3. User clicks link → `GET /api/auth/verify?token=xxx`
4. Laravel verifies token, marks it used, issues a Sanctum session cookie
5. SPA is redirected to `/gallery`

Sanctum uses cookie-based SPA auth. The Vue fetch wrapper sends `credentials: 'include'` and reads the `XSRF-TOKEN` cookie to set the `X-XSRF-TOKEN` request header.

---

## Deployment — DigitalOcean App Platform

The app has two components in one App Platform app:

- **PHP component** (`api/`) — Laravel backend
- **Static site component** (`ui/`) — Vue SPA (output of `npm run build`)

External resources:
- **Managed PostgreSQL** cluster (linked as `DATABASE_URL`)
- **Spaces** bucket for image storage + CDN

App Spec file: `.do/app.yaml` (to be added).

---

## Git Conventions

- Branch naming: `feature/<slug>`, `fix/<slug>`, `chore/<slug>`
- Commit style: conventional commits (`feat:`, `fix:`, `chore:`, `docs:`)
- `main` is the production branch
