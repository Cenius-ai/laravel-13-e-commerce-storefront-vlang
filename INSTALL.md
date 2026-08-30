# INSTALL.md — NEOSHOP

## Prerequisites

- PHP 8.3+
- Composer
- Node.js 20+ and npm

## Step 1: Install dependencies

```bash
composer install --no-interaction
npm install
```

## Step 2: Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

## Step 3: Set up database and seed data

```bash
touch database/database.sqlite
php artisan migrate --seed
```

## Step 4: Build frontend assets

```bash
npm run build
```

## Step 5: Run in development

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Open http://localhost:8000 in your browser.

## One-command setup

```bash
cp .env.example .env && php artisan key:generate && touch database/database.sqlite && php artisan migrate --seed && npm install && npm run build && php artisan serve --host=0.0.0.0 --port=8000
```

## Demo login

Use `cenius@cenius.ai` / `cenius` for full admin access, or `admin@example.com` / `password`.
