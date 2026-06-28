# College Journal MVP

Laravel MVP of an electronic journal for a college-like environment. This public portfolio copy uses one-click demo role entry, so reviewers do not need account credentials.

## Features

- Admin dashboard.
- User, group, subject and teacher assignment management.
- Teacher grade table with group analytics.
- Student dashboard with current grades and summary.
- Role-based access policies.
- Demo seed data for SQLite.
- Presentation notes in `docs`.

## Tech Stack

- PHP / Laravel
- Blade
- Tailwind CSS
- Alpine.js
- SQLite for the local demo database
- Vite

## Demo Entry

The home page has direct demo buttons:

- Demo: student
- Demo: teacher
- Demo: administrator

No manual login/password entry is required for the demo flow after seeding the database.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm run build
php artisan serve
```

Open:

```text
http://localhost:8000
```

## Publication Notes

This is a GitHub-safe copy. Runtime files, `.env`, dependency folders, cache, logs, Docker/Laragon files, database dumps and real institution branding were removed or replaced with neutral demo assets. It does not require an external database service or shared credentials.
