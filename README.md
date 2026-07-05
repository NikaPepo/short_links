# Short Links

A self-hosted URL shortener with click tracking, a personal cabinet for
authenticated users, and a Filament-powered admin panel.

Built on **Laravel 13**, **Laravel Breeze** (Blade), and **Filament v4**.

---

## Features

- **Authentication** — register / login / logout / password reset / email verification
  via Laravel Breeze.
- **Short links** — paste a long URL, get a 6–8 character base62 slug.
- **Redirect** — `GET /{slug}` performs a `302` to the original URL and records
  the click (IP, user-agent, timestamp).
- **Personal cabinet** (`/links`) — list your own links, create new ones,
  view per-link click history, delete links.
- **Statistics** — every click captures the IP, user-agent and timestamp.
  The cabinet shows total clicks, last click time, and a paginated history.
  IPs are displayed masked (last octet/segment hidden).
- **Admin panel** (`/admin`) — Filament v4 with three resources:
  - **Users** — list / create / edit users; can promote to admin. Self-revoke
    of admin access is blocked.
  - **Links** — every link in the system, with a click history tab.
  - **Link clicks** — read-only audit log of every redirect.
- **CLI helper** — `php artisan make:admin` creates or updates an admin user.

---

## Stack

| Layer | Tool |
|---|---|
| Framework | Laravel 13.8 |
| Auth | Laravel Breeze (Blade) |
| Admin | Filament v4 |
| Database | MySQL 8 |
| Cache / session / queue | MySQL (`database` driver) |
| Frontend | Vite + Tailwind CSS |
| Containers | PHP 8.4-FPM, Nginx, MySQL, Redis, Node 22 |

---

## Quick start (Docker)

```bash
# 1. Clone
git clone https://github.com/NikaPepo/short_links && cd short-links

# 2. Environment
cp .env.example .env

# 3. Build & start stack
#    --build is required on first run: it builds the PHP image with
#    the `intl` and `zip` extensions that Filament v4 needs.
docker compose up -d --build

# 4. PHP dependencies
docker compose exec app composer install

# 5. Application key
docker compose exec app php artisan key:generate

# 6. Database schema + seed (creates default users)
docker compose exec app php artisan migrate --seed --force

# 7. Frontend dependencies
docker compose exec node npm install

# 8. Frontend build
docker compose exec node npm run build
```

The app is then reachable at `http://localhost:${APP_PORT}` (default `8080`).

---

## Default users (after seeding)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `password` |
| User | `test@example.com` | `password` |

After `migrate:fresh` the admin is wiped. Recreate it with:

```bash
docker compose exec app php artisan make:admin
```

The command is interactive — it prompts for email and password, validates them,
and either creates a new admin or updates an existing one (with a confirmation
step).

---


## Routing overview

| URL | View | Who |
|---|---|---|
| `/` | redirect | admin → `/admin`, user → `/dashboard`, guest → `/login` |
| `/login`, `/register`, `/forgot-password` | `resources/views/auth/*` | guest |
| `/dashboard` | `dashboard.blade.php` | any authenticated user |
| `/links` | `cabinet/links/index.blade.php` | authenticated |
| `/links/create` | `cabinet/links/create.blade.php` | authenticated |
| `/links/{link}` | `cabinet/links/show.blade.php` | owner only (403 otherwise) |
| `/admin` | Filament Dashboard | `is_admin=true` only |
| `/admin/links` | Filament `LinkResource` | admin |
| `/admin/users` | Filament `UserResource` | admin |
| `/admin/link-clicks` | Filament `LinkClickResource` | admin |
| `/{slug}` | `RedirectController` (302) | public |

The `/{slug}` route is **last** in `routes/web.php` and constrained to
`[A-Za-z0-9]{6,12}` so it never shadows `/admin`, `/dashboard`, `/links`,
`/profile`, or any auth route.

---

## Architecture notes

### Slug generation

`App\Models\Link::generateUniqueSlug()` produces a random base62 string of
length 6, checks it against the database, and retries up to 5 times. If every
attempt collides, it recurses with `length + 1` (capped at 12). A small block
list prevents reserved words (`admin`, `login`, `register`, etc.) from being
generated.

### Click tracking

`App\Http\Controllers\RedirectController` is a single-action invokable. On hit:

1. `Link::where('slug', ...)->firstOrFail()`.
2. `LinkClick::create([...])` with the request IP and user-agent.
3. The denormalized `clicks_count` and `last_clicked_at` columns are updated
   inside a `Link::withoutTimestamps()` block so each click does not bump
   `updated_at`.
4. `302` redirect to the original URL.

Anonymous clicks are recorded — short URLs are intentionally public.

### Authorization

- Cabinet: `abort_unless($link->user_id === $request->user()->id, 403)`.
- Admin: `User::canAccessPanel()` returns `$this->is_admin === true`. Filament's
  `Authenticate` middleware enforces this; non-admins receive `403`.
- Self-edit protection: `UserResource`'s `is_admin` toggle is `disabled()` and
  excluded from dehydration when editing your own record, so you cannot revoke
  your own admin access through the form.

### Filament setup

- One panel: `admin`, path `/admin`, login enabled.
- Auto-discovery scans `app/Filament/Resources/` for `*Resource.php` classes.
- The panel is registered in `bootstrap/providers.php` via
  `App\Providers\Filament\AdminPanelProvider`.

---

## Project layout

```
app/
├── Console/Commands/MakeAdmin.php           # php artisan make:admin
├── Filament/Resources/                      # admin panel
│   ├── Links/                               # /admin/links
│   ├── LinkClicks/                          # /admin/link-clicks
│   └── Users/                               # /admin/users
├── Http/Controllers/
│   ├── Auth/                                # Breeze auth controllers
│   ├── Cabinet/LinkController.php           # /links CRUD
│   └── RedirectController.php               # /{slug} → 302
├── Models/
│   ├── User.php                             # implements FilamentUser
│   ├── Link.php                             # generateUniqueSlug()
│   └── LinkClick.php                        # masked_ip accessor
└── Providers/Filament/AdminPanelProvider.php

database/migrations/
├── ..._add_is_admin_to_users_table.php
├── ..._create_links_table.php
└── ..._create_link_clicks_table.php

resources/views/
├── auth/                                    # Breeze auth pages
├── cabinet/links/{index,create,show}.blade.php
├── dashboard.blade.php
├── layouts/{guest,app,navigation}.blade.php
└── components/

docker/
├── php/Dockerfile                           # PHP 8.4 + intl + zip
└── nginx/app.conf
```

