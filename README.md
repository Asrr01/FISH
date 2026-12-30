# FISH — Fault and Inventory System Hub

> NFC-Integrated Fault Reporting & AI Servicing Management System  


---

## Project Info

| Detail | Info |
|--------|------|
| **Subject** | Systems Integration & Architecture (Capstone) |
| **School** | Polytechnic University of the Philippines |
| **Course** | DIT 3-1, Group 5 |

### Team Members & Roles

| Name | Role |
|------|------|
| Zack Enzo Rafael | Project Manager & QA |
| Joshua Dale B. Jemino | Backend & Database |
| Ceejay Eusebio | Frontend Developer |
| Jessica Limbo | UI/UX & Business Analyst |
| Karl Eizel Arcibal | UI/UX & System Analyst |

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 13 + Livewire 4 |
| Styling | Tailwind CSS 4 (Vite) |
| Admin Panel | Filament PHP 5 |
| Database | PostgreSQL 17 via Supabase |
| AI Integration | Google Gemini (`gemini-3.1-flash-lite`) |
| WebSockets | Laravel Reverb |
| Auth | Laravel built-in |

---

## Local Setup (First Time Only)

### Prerequisites — Install These First

| Tool | Download | Purpose |
|------|----------|---------|
| **Git** | https://git-scm.com/download/win | Version control |
| **Laravel Herd** | https://herd.laravel.com/windows | PHP + local server |
| **Node.js LTS** | https://nodejs.org | Frontend assets |
| **VS Code** | https://code.visualstudio.com | Code editor |

---

### Step 1 — Clone the Repository

Open **Git Bash** and run:

```bash
cd ~/Herd
git clone https://github.com/Asrr01/FISH.git
cd FISH
```

---

### Step 2 — Install PHP Dependencies

```bash
composer install
```

---

### Step 3 — Set Up Environment File

```bash
cp .env.example .env
php artisan key:generate
```

Then open the `.env` file and fill in the database credentials — **ask dev lead for the values**:

```ini
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.cjwwglxrvijnhxqnvvvi
DB_PASSWORD=<ask Joshua>
```

Also set (see `.env.example`):

```ini
APP_TIMEZONE=Asia/Manila
ENABLE_DEMO_PORTAL=false   # true only for local demos — exposes /demo with every device + NFC UID
GEMINI_API_KEY=            # optional; AI triage falls back to keyword rules when empty
```

> ⚠️ **Never commit the `.env` file to GitHub.** It is already in `.gitignore`.

---

### Step 4 — Run Database Migrations

```bash
php artisan migrate
```

---

### Step 5 — Install Frontend Dependencies

```bash
npm install
```

---

## Running the App

Laravel Herd serves this folder at **http://fish.test** (the host file entry is added automatically when the folder is inside `~/Herd` / `D:\Herd`).

```bash
# Build the frontend once (required — Laravel needs public/build/manifest.json)
npm install
npm run build

# Optional: live dev stack (Reverb + PHP server + queue + Vite hot reload)
composer dev
# or the plain fallback: php artisan serve  +  npm run dev
```

Open **http://fish.test** (or http://127.0.0.1:8000 if you used `php artisan serve`).

> The `/demo` page (lists every device + NFC UID) is only available when `ENABLE_DEMO_PORTAL=true` or the app is running locally (`APP_ENV=local`).

### Deploy notes
The `Dockerfile` + `docker/` folder (nginx + php-fpm + supervisor + Reverb) is used by the Render/blitz.cloud deployment; it runs `migrate --force`-ready caches on start. Don't run `migrate:fresh` or `db:seed` against the shared Supabase database.

---

## Coding Conventions

| Area | Tool / rule | Command |
|------|-------------|---------|
| PHP formatting | Laravel Pint (`pint.json`, laravel preset) | `composer format` / `composer format:check` |
| PHP types | Larastan/PHPStan level 7 (memory limit 1G) | `composer types:check` |
| JS / CSS / JSON | Prettier (`.prettierrc.json`) | `npm run format:frontend` / `npm run format:frontend:check` |
| Blade | No auto-formatter — keep edits minimal to avoid noisy diffs | — |
| Naming | PascalCase classes, camelCase methods, kebab-case Blade folders, `Schema`/`Table`/`Page` classes per Filament resource | — |
| Tests | Pest, `tests/Feature` for HTTP/Livewire, `tests/Unit` for pure logic | `php artisan test` |

Before pushing: `composer test` (runs format check + type check + tests) and `npm run format:frontend:check`.

---

## Git Branching Workflow

> ⚠️ **The `main` branch is protected.** You cannot push to it directly. All changes go through Pull Requests.

### Branch Structure

```
main  ← stable, demo-ready code only (protected)
└── dev  ← shared working branch (everyone merges here)
      ├── feat/jemino-filament-panel
      ├── feat/eusebio-login-ui
      └── feat/jemino-gemini-service
```

---

### Starting New Work (Every Feature)

```bash
# 1. Always start from the latest dev
git checkout dev
git pull origin dev

# 2. Create your own branch
git checkout -b feat/your-name-feature-name
# Examples:
#   feat/jemino-migrations
#   feat/eusebio-dashboard-ui
#   fix/jemino-ticket-bug
```

---

### Saving & Pushing Your Work

```bash
# Check what files you changed
git status

# Stage all changes
git add .

# Commit with a descriptive message
git commit -m "feat: add login page layout"

# Push your branch to GitHub
git push -u origin feat/your-name-feature-name
```

---

### Opening a Pull Request

1. Go to **https://github.com/Asrr01/FISH**
2. Click **"Compare & pull request"** (yellow banner)
3. Set the **base branch** to `dev` ← important!
4. Write a short description of what you changed
5. Click **Create pull request**
6. Tag the **dev lead** to review

---

### Commit Message Format

Use this format so the history stays readable:

| Prefix | Use for |
|--------|---------|
| `feat:` | New feature or page |
| `fix:` | Bug fix |
| `ui:` | HTML/Blade/CSS changes only |
| `db:` | Migration or schema changes |
| `refactor:` | Code cleanup, no behavior change |
| `docs:` | README or documentation update |

**Examples:**
```
feat: add NFC device registration form
fix: resolve ticket status not updating
ui: redesign dashboard card layout
db: add priority index to tickets table
```

---

### ⚠️ Rules

- ❌ **Never** run `git push origin main`
- ❌ **Never** commit the `.env` file
- ✅ Always create a branch before starting work
- ✅ Always target `dev` (not `main`) in Pull Requests
- ✅ Pull from `dev` before starting each day

---

## Project Structure (Key Folders)

```
FISH/
├── app/
│   ├── Models/          ← Database models (User, Device, Ticket...)
│   ├── Livewire/        ← Livewire component logic (PHP)
│   └── Services/        ← GeminiService, NfcService...
├── database/
│   └── migrations/      ← All database table definitions
├── resources/
│   └── views/
│       ├── layouts/     ← Main app layout (header, nav, footer)
│       └── livewire/    ← Page templates — FRONTEND DEV WORKS HERE
├── routes/
│   └── web.php          ← URL routes
└── .env                 ← Local config (never commit this!)
```

> **Frontend dev note:** Your work is mostly inside `resources/views/livewire/` and `resources/views/layouts/`. These are plain HTML files with some extra Blade tags.

---

## Database Schema

| Table | Description |
|-------|-------------|
| `users` | Technicians & Admins (UUID-based) |
| `devices` | NFC-registered hardware assets |
| `tickets` | Fault/service requests |
| `chat_messages` | AI diagnostic conversation history |
| `maintenance_logs` | Permanent repair audit trail |

All tables use **UUID primary keys** and **PostgreSQL-native timestamps with timezone**.

---

*Last updated: November 2026 — Jemino*
