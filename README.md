# Complaint Management Application

Full-stack **complaint ticketing** system: **Laravel** (JSON API) + **Vue 3** (SPA) + **MySQL**. Roles: **client**, **agent**, **administrator**.

> **Note:** Composer installed **Laravel 12** on this machine because the latest Laravel skeleton requires PHP 8.3+. The code follows the same structure and features you would use on Laravel 11 (Sanctum tokens, Eloquent, API routes).

## Project layout

| Folder       | Description                          |
|-------------|---------------------------------------|
| `backend/`  | Laravel API, migrations, seeders       |
| `frontend/` | Vue 3 + Vite + Pinia + Vue Router     |

## Prerequisites

- **PHP** 8.2+ with extensions: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, **`zip`**, **`gd`** (needed for `maatwebsite/excel` / `phpoffice/phpspreadsheet`)
- **Composer**
- **MySQL** (e.g. XAMPP / MariaDB)
- **Node.js** 18+ (recommended 20 LTS) and npm
- **Apache** (optional for production; local dev often uses `php artisan serve` + Vite)

### XAMPP (Windows)

1. Enable `extension=gd` and `extension=zip` in `php.ini` (Apache **and** CLI if you run Artisan from the terminal).
2. Add PHP to PATH or run Composer/Artisan via full paths.

### OneDrive / `bootstrap/cache` not writable

If `php artisan` fails with *bootstrap/cache must be present and writable*:

- Move the project outside OneDrive, **or**
- In PowerShell (as needed):  
  `icacls "backend\bootstrap\cache" /grant %USERNAME%:F /T`  
  or exclude the folder from OneDrive sync.

### Composer platform requirements

If Composer complains about `ext-zip` or `ext-gd` on CLI, enable those extensions in the **CLI** `php.ini`, or temporarily:

`composer install --ignore-platform-req=ext-zip --ignore-platform-req=ext-gd`

(Runtime exports still need these extensions when generating Excel/PDF.)

---

## Backend setup (`backend/`)

```bash
cd backend
composer install
copy .env.example .env   # Windows: copy; Linux/macOS: cp
php artisan key:generate
```

Edit **`.env`**:

- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` for MySQL  
- `CORS_ALLOWED_ORIGINS=http://localhost:5173` (add more origins comma-separated if needed)

Create the database (e.g. `complaint_app` in phpMyAdmin), then:

```bash
php artisan migrate --seed
php artisan serve
```

API base URL: `http://localhost:8000/api`

### Seeded accounts (password: `password`)

| Email               | Role   |
|---------------------|--------|
| admin@example.com   | admin  |
| agent1@example.com  | agent  |
| agent2@example.com  | agent  |
| client1@example.com | client |
| client2@example.com | client |

---

## Frontend setup (`frontend/`)

```bash
cd frontend
copy .env.example .env
npm install
npm run dev
```

Default SPA: `http://localhost:5173`

`.env`:

```env
VITE_API_URL=http://localhost:8000/api
```

Production build:

```bash
npm run build
```

Serve `frontend/dist` with Apache/Nginx, or preview locally:

```bash
npm run preview
```

---

## API summary (all under `/api` except login)

- **Auth:** `POST /auth/login`, `POST /auth/logout`, `GET /auth/me` — **Laravel Sanctum** personal access tokens (`Authorization: Bearer …`).
- **Complaints:** CRUD (scoped by role), `PUT .../assign` (admin), `PUT .../status` (admin/agent).
- **Categories:** public read for authenticated users; write (admin).
- **Comments:** `GET/POST` on complaint (post: admin/agent on assigned workflow).
- **Reports:** period, status, category, agent performance; `GET .../export/pdf`, `GET .../export/excel` (admin/agent).
- **Users:** `GET /users`, `PATCH /users/{id}/role` (admin).

---

## Security

- Sanctum `auth:sanctum` on protected routes.
- Role middleware `role:admin`, `role:client`, `role:admin,agent`.
- Form requests validate input; passwords hashed with bcrypt (Laravel `hashed` cast).
- CORS driven by `config/cors.php` and `CORS_ALLOWED_ORIGINS`.

---

## Optional: Apache virtual host

Point document root to `frontend/dist` for the SPA and **proxy** `/api` to `http://127.0.0.1:8000/api`, or run the API on Apache with `public/` as docroot and adjust `VITE_API_URL` / CORS to your domain.

---

## Troubleshooting

| Issue | Suggestion |
|--------|------------|
| Excel/PDF export 500 | Enable `zip` + `gd`; check `storage/logs/laravel.log`. |
| CORS errors | Set `CORS_ALLOWED_ORIGINS` to exact SPA origin (scheme + host + port). |
| 401 after login | Confirm `VITE_API_URL` includes `/api` and token is stored (see Application → Local Storage). |
| Vite build errors on very new templates | This repo pins **Vite 5** + **Tailwind 3** for broader Node compatibility. |

---

## License

MIT (same as Laravel & Vue defaults). Use and adapt freely for your course or production deployment.
