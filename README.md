# AfyaConnect

AfyaConnect is a Laravel healthcare platform for connecting patients with nearby healthcare services. It includes role-based dashboards for patients, doctors, nurses, therapists, hospitals, labs, pharmacies, and system administrators.

## Features

- Patient appointment booking and service requests
- Nearby hospitals, labs, and pharmacies
- Doctor appointment management and prescriptions
- Nurse and therapist job workflows
- Lab bookings and test result uploads
- Pharmacy medicine requests, prescription lookup, and order handling
- Wallet and payment flow support
- English and Swahili language files

## Tech Stack

- PHP 8.2+
- Laravel 12
- Laravel Breeze authentication
- SQLite or another Laravel-supported database
- Vite, Tailwind CSS, and Alpine.js

## Setup

Clone the project and install dependencies:

```bash
composer install
npm install
```

Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`. For SQLite, create the database file if it does not exist:

```bash
touch database/database.sqlite
```

Run migrations:

```bash
php artisan migrate
```

Build frontend assets:

```bash
npm run build
```

## Development

Start the Laravel server:

```bash
php artisan serve
```

In another terminal, start Vite:

```bash
npm run dev
```

You can also use the Composer development script, which starts the server, queue listener, logs, and Vite together:

```bash
composer run dev
```

## Testing

Run the test suite:

```bash
composer test
```

## Main Routes

- `/login` - sign in
- `/register` - create an account
- `/patient/dashboard` - patient dashboard
- `/doctor/dashboard` - doctor dashboard
- `/nurse/dashboard` - nurse dashboard
- `/therapist/dashboard` - therapist dashboard
- `/hospital/dashboard` - hospital admin dashboard
- `/lab/dashboard` - lab admin dashboard
- `/pharmacy/dashboard` - pharmacy admin dashboard
- `/admin/dashboard` - system admin dashboard

Most routes require authentication and the correct user role.

## License

This project is based on Laravel and uses the MIT license.
