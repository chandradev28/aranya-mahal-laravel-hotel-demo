# Aranya Mahal — Hotel Booking Demo

A fictional heritage hotel website set in Jaipur, built with Laravel. Visitors can browse rooms, check sample availability, and send a stay request. The stay desk can review requests and update their status in the admin area.

This is a portfolio demo. Room details and prices are examples. It does not take payments or send booking emails.

## Features

- Responsive hotel homepage with original generated images
- Room listings and date-based availability search
- Booking request form with validation and a unique reference number
- Admin login and booking request management
- JSON API for listing rooms and creating booking requests

## Stack

- PHP 8.3+
- Laravel 13
- Blade, CSS, and vanilla JavaScript
- SQLite for local development
- Vite for frontend assets

## Run locally

You need PHP, Composer, and Node.js with npm installed.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, use this instead of `cp`:

```powershell
Copy-Item .env.example .env
```

Create the local SQLite file if it does not exist:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

In `.env`, keep `DB_CONNECTION=sqlite` and set `DEMO_ADMIN_PASSWORD` to a local demo password. Then run:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. The local admin page is at `/admin/login`; its email is `concierge@aranyamahal.test`, with the password you set in `.env`.

## API

- `GET /api/v1/rooms` — list active room types
- `POST /api/v1/booking-requests` — submit a booking request as JSON

The website’s own booking form uses Laravel web routes. New requests start as pending and must be reviewed by the stay desk.
