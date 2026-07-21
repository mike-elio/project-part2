# Laravel Product and Task Manager

A Laravel 12 web application for organizing products, tasks, and users with Laravel's MVC structure.

## Features and Structure

- Product, Task, and User domain models
- Web routes and server-rendered resources
- Database migrations and seeders
- Laravel validation and Eloquent ORM
- PHPUnit-based automated testing
- Vite-powered frontend assets

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- A supported database configured through `.env`

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure the database connection in `.env`, then run:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

## Tests

```bash
composer test
```

## Main Directories

- `app/Models/` — Product, Task, and User models
- `routes/` — application routes
- `database/` — migrations, factories, and seeders
- `resources/` — views and frontend source files
- `tests/` — automated tests
