# GlowByZee Aesthetics Clinic

Official website for **GlowByZee Aesthetics Clinic** (Beauty • Aesthetics • Wellness, United Kingdom), built with Laravel 12, Inertia.js v2, Vue 3, and Tailwind CSS 4.

## Requirements

- PHP >= 8.2 (with `gd` extension)
- Composer
- Node.js & npm
- MySQL (or MariaDB)

## Local Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
# Configure DB_DATABASE, DB_USERNAME, DB_PASSWORD (and optional SEED_ADMIN_PASSWORD) in .env
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

## Admin Login

Staff can sign in at `/login` using the seeded admin account (`glowbyzeeglitz@gmail.com` / username `admin`).

- Set `SEED_ADMIN_PASSWORD` in `.env` before running `php artisan db:seed` to choose the initial admin password.
- If `SEED_ADMIN_PASSWORD` is left blank, `UserSeeder` generates a random 16-character password and prints it in the terminal output.

## Verification

```bash
npm run build
php artisan test
```
