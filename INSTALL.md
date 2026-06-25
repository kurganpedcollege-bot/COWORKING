# Coworking Booking - Yii2 Basic

## Requirements

- PHP 7.4+
- MySQL 5.7+
- Composer

## Install

```bash
cd coworking-booking
composer install
```

```sql
CREATE DATABASE coworking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Edit `config/db.php` (host, user, password).

```bash
php yii migrate --interactive=0
php -S localhost:8080 -t web
```

Open: http://localhost:8080

## Demo accounts

| Login | Password | Role |
|-------|----------|------|
| admin | admin123 | Admin |
| user  | user123  | User |

Admin panel: http://localhost:8080/admin

## Features

- Registration, login, logout, remember me
- Roles: guest, user, admin (column users.role)
- Workspace list, filters (type, capacity, availability date)
- Map grid (map_row, map_col)
- Free time slots per workspace
- Booking with conflict check
- Cancel booking >= 1 hour before start
- User profile and booking history
- Admin CRUD: users, workspaces, bookings, tariffs
- Dashboard stats: counts, popular workspaces, occupancy by day

## Migrations

1. users
2. workspaces
3. tariffs
4. bookings
5. payments
6. seed data
7. workspace map fields (outlet, window, map_row, map_col)

## SQL dump

See `sql/schema.sql`

## Laragon / Windows: `php yii migrate` prints source code

The file `yii` must be **UTF-8 without BOM** and start with `<?php` (no invisible bytes before it). If the console dumps the file as text, re-save `yii` in your editor as UTF-8 without BOM, or copy `yii` from this repository again.

Alternatively run:

```bat
yii.bat migrate
```

Or Laragon PHP explicitly:

```bat
C:\laragon\bin\php\php-8.x.x-Win32-vs16-x64\php.exe yii migrate
```
