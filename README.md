# Uptime Monitor

A Laravel-based web application that periodically checks website availability and sends email alerts when a site goes down.

## Features

- Monitor multiple websites per client
- Automated HTTP health checks every 15 minutes
- Email alerts on downtime (up → down transition only, no alert spam)
- Vue 3 dashboard to browse clients and their monitored websites
- Redis-backed async job queue for scalable background processing

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 13
- **Frontend**: Vue 3, Inertia.js, Tailwind CSS 4, Vite
- **Database**: MySQL
- **Queue / Cache**: Redis
- **Email**: AWS SES (configurable)

## Requirements

- PHP 8.3+
- Composer
- Node.js & npm
- MySQL
- Redis

## Installation

```bash
# Install all dependencies, set up .env, run migrations, and build assets
composer setup
```

This runs `composer install`, copies `.env.example` → `.env`, generates the app key, runs migrations, installs npm packages, and builds frontend assets.

Configure your environment variables in `.env` before running (see [Configuration](#configuration)).

## Running Locally

```bash
composer run dev
```

This concurrently starts:
- PHP dev server (`php artisan serve`)
- Queue worker (`php artisan queue:listen`)
- Log monitor (`php artisan pail`)
- Vite dev server (`npm run dev`)

The app will be available at `http://localhost:8000`.

## Configuration

Copy `.env.example` to `.env` and update the following:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uptime
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

# Queue / Cache / Session
QUEUE_CONNECTION=redis
CACHE_STORE=redis
SESSION_DRIVER=redis

# Mail (AWS SES by default)
MAIL_MAILER=ses
MAIL_FROM_ADDRESS=do-not-reply@example.com
MAIL_FROM_NAME="Uptime Monitor"
```

## Database Schema

**clients**
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary key |
| name | string | |
| email | string | Unique — receives downtime alerts |

**websites**
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary key |
| client_id | bigint | Foreign key → clients |
| url | string (2048) | |
| is_active | boolean | Default: true |
| last_status | enum | `up`, `down`, `unknown` |
| last_checked_at | timestamp | Nullable |

## How It Works

1. The scheduler runs `DispatchWebsiteChecks` every 15 minutes (single-server, non-overlapping).
2. For each active website, a `CheckWebsite` job is pushed onto the `checks` queue.
3. Each job makes a HEAD request (falls back to GET on 405). A successful response or redirect = **up**; a failure or error = **down**.
4. On a **down** transition, a `SendDowntimeAlert` job is dispatched to the `alerts` queue, which emails the client.

## Production

Start the queue worker and scheduler:

```bash
php artisan queue:work redis --queue=alerts,checks,default
php artisan schedule:run
```

Build frontend assets for production:

```bash
npm run build
```

## Testing

```bash
php artisan test
```

Tests cover the scheduler, HTTP check logic, downtime alert job, and mail content. The test suite uses a separate MySQL database (`um_test_*` prefix) with a synchronous queue driver.

## Routes

| Method | Path | Description |
|--------|------|-------------|
| GET | `/` | Dashboard — lists all clients |
| GET | `/clients/{client}/websites` | JSON list of active websites for a client |
