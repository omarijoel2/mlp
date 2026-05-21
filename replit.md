# Mpesa Dashboard

A Laravel-based web application for managing and tracking Mpesa mobile payment transactions.

## Overview

This dashboard monitors C2B (Customer to Business), B2C (Business to Customer), and B2B (Business to Business) transactions, manages payment shortcodes, and organizes services associated with these payments.

## Tech Stack

- **Backend:** Laravel 9.x (PHP 8.2)
- **Database:** PostgreSQL (Replit managed)
- **Frontend:** Bootstrap 4, jQuery, Blade templates
- **Asset bundling:** Laravel Mix (Webpack)

## Running the App

The app runs via the "Start application" workflow which serves on port 5000.

To start manually:
```
DB_CONNECTION=pgsql DB_HOST=helium DB_PORT=5432 DB_DATABASE=heliumdb DB_USERNAME=postgres DB_PASSWORD= php artisan serve --host=0.0.0.0 --port=5000
```

## Building Frontend Assets

Frontend assets require Node.js 20 with the legacy OpenSSL flag:
```
NODE_OPTIONS=--openssl-legacy-provider npm run production
```

## Database

Uses Replit's built-in PostgreSQL database. Migrations run automatically.
To run migrations manually:
```
DB_CONNECTION=pgsql DB_HOST=helium DB_PORT=5432 DB_DATABASE=heliumdb DB_USERNAME=postgres DB_PASSWORD= php artisan migrate
```

## Key Features

- Transaction monitoring dashboard
- Shortcode management (Mpesa Consumer Key, Secret, Passkey)
- Service categorization
- Mpesa webhook callbacks (C2B validation/confirmation)
- User management with roles
- PDF and Excel export

## User Preferences

- Uses PostgreSQL instead of MySQL (MySQL not available in Replit environment)
- Laravel upgraded from 7.x to 9.x for PHP 8.2 compatibility
- NODE_OPTIONS=--openssl-legacy-provider required for webpack build with Node 20
