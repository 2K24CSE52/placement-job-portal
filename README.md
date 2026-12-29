# Placement Job Portal

A web-based placement and job portal built with Laravel, Vue.js, Inertia.js and MySQL.

## Tech Stack

| Technology   | Version  |
| ------------ | -------- |
| PHP          | 8.3.38   |
| Laravel      | 13.49.0  |
| MySQL        | 8.4.3    |
| Node.js      | 22.24.0  |
| npm          | 10.9.9   |
| Composer     | 2.10.3   |
| Vue.js       | 3        |
| Inertia.js   | 3        |
| TypeScript   | Included |
| Tailwind CSS | 4        |

## Requirements

- PHP 8.3+
- Composer 2+
- Node.js 22+
- npm
- MySQL 8+
- Git
- Laragon (recommended for Windows)

## Installation

Clone the repository:

    git clone https://github.com/2K24CSE52/placement-job-portal.git

    cd placement-job-portal

Install PHP dependencies:

    composer install

Install frontend dependencies:

    npm install

Create environment configuration:

    copy .env.example .env

Generate application key:

    php artisan key:generate

Create a MySQL database named:

    placement_job_portal

Configure database credentials in `.env`.

Run migrations:

    php artisan migrate

## Run Locally

Start Laravel:

    php artisan serve

Start Vite in another terminal:

    npm run dev

Open:

    http://127.0.0.1:8000

## Production Build

    npm run build

## Tests

    php artisan test

## Security and Data Policy

- Never commit `.env` or private credentials.
- `.env.example` contains sample configuration only.
- `vendor/` and `node_modules/` are excluded from Git.
- Use only fake or synthetic data during development and testing.
- Never use real passwords or private personal information.

## Git Workflow

- `main`: Stable project branch.
- `develop`: Development integration branch.
- `feat/*`: Individual feature branches.

Changes are integrated into `develop` through Pull Requests.

## Project Status

Week 1 — Project Setup and Database Planning.
