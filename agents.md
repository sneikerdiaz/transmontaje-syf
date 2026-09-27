# Laravel 13 & Sail Project Context
This is a dynamic web application built with **Laravel 13.x** and **Tailwind CSS via Vite**. The development environment is fully containerized using **Laravel Sail** (`./vendor/bin/sail`).

## Environment Constraints
- All artisan, composer, and node commands MUST be executed through Sail. 
  - *Example:* Use `./vendor/bin/sail artisan ...` instead of `php artisan ...`.
  - *Example:* Use `./vendor/bin/sail npm ...` instead of `npm ...`.

## Token Optimization & Strict Exclusions
To optimize token usage and avoid budget exhaustion, follow these rules strictly:
1. **NEVER read or index** files inside the following directories:
   - `vendor/` (Heavy backend dependencies)
   - `node_modules/` (Heavy frontend dependencies)
   - `storage/framework/` & `storage/logs/` (Caches and local sessions)
   - `bootstrap/cache/`
   - `.git/`
2. **Focus Areas:** When analyzing features, focus only on:
   - `app/` (Controllers, Models, Actions)
   - `routes/` (Web and API routes)
   - `resources/views/` (Blade / Tailwind UI layouts)
   - `config/` & `database/` (Migrations and factories)
3. **Tailwind Architecture:** Note that the project utilizes `@tailwindcss/vite` alongside legacy dependencies. Do not perform global scans on style files unless specifically asked using `@`