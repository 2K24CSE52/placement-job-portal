# Placement Job Portal

A web-based placement and job portal built with Laravel and Vue.js.

## Tech Stack

- Laravel 13
- PHP 8.3+
- Vue.js 3
- Inertia.js
- TypeScript
- Tailwind CSS 4
- MySQL 8+

## Requirements

- PHP 8.3 or higher
- Composer
- Node.js 22+
- npm
- MySQL

## Installation

1. Clone the repository.
2. Install PHP dependencies:

   composer install

3. Install frontend dependencies:

   npm install

4. Create environment file:

   copy .env.example .env

5. Generate application key:

   php artisan key:generate

6. Configure database credentials in `.env`.

7. Run database migrations:

   php artisan migrate

## Run Locally

Start the Laravel server:

    php artisan serve

Start the frontend development server in another terminal:

    npm run dev

Open http://127.0.0.1:8000 in your browser.

## Build

    npm run build

## Project Status

Initial project setup and configuration.