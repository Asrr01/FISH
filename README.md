# 🐟 FISH — Fault and Inventory System Hub

> NFC-Integrated Fault Reporting & AI Servicing Management System  
> **TheNet.Com (TNC) Cyber Cafe, Tomas Morato**

---

## 📋 Project Info

| Detail | Info |
|--------|------|
| **Subject** | Systems Integration & Architecture (Capstone) |
| **School** | Polytechnic University of the Philippines |
| **Course** | DIT 3-1, Group 5 |
| **Semester** | A.Y. 2026–2027 |

### 👥 Team Members & Roles

| Name | Role |
|------|------|
| Joshua Dale B. Jemino | Backend & Database Lead |
| Eusebio *(surname)* | Frontend Developer |
| *(add other members)* | *(role)* |

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 11 + Livewire 3 |
| Styling | Tailwind CSS |
| Admin Panel | Filament PHP 3 |
| Database | PostgreSQL 17 via Supabase |
| AI Integration | Google Gemini 1.5 Flash |
| WebSockets | Laravel Reverb |
| Auth | Laravel built-in |

---

## ⚙️ Local Setup (First Time Only)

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

Then open the `.env` file and fill in the database credentials — **ask Joshua for the values**:

```ini
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.cjwwglxrvijnhxqnvvvi
DB_PASSWORD=<ask Joshua>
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

## 🚀 Running the App

You need **two** Git Bash windows open at the same time:

```bash
# Window 1 — PHP backend server
php artisan serve

# Window 2 — Tailwind CSS compiler
npm run dev
```

Open your browser and go to: **http://127.0.0.1:8000**

---

## 🌿 Git Branching Workflow

> ⚠️ **The `main` branch is protected.** You cannot push to it directly. All changes go through Pull Requests.

### Branch Structure

```
main  ← stable, demo-ready code only (protected)
└── dev  ← shared working branch (everyone merges here)
      ├── feat/joshua-filament-panel
      ├── feat/eusebio-login-ui
      └── feat/joshua-gemini-service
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
#   feat/joshua-migrations
#   feat/eusebio-dashboard-ui
#   fix/joshua-ticket-bug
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
6. Tag **Joshua** to review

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

## 📁 Project Structure (Key Folders)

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

## 🗄️ Database Schema

| Table | Description |
|-------|-------------|
| `users` | Technicians & Admins (UUID-based) |
| `devices` | NFC-registered hardware assets |
| `tickets` | Fault/service requests |
| `chat_messages` | AI diagnostic conversation history |
| `maintenance_logs` | Permanent repair audit trail |

All tables use **UUID primary keys** and **PostgreSQL-native timestamps with timezone**.

---

*Last updated: November 2026 — Joshua Dale B. Jemino*
