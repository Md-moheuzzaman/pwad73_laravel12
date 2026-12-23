# GoBus – Online Bus Ticket Booking System

A web-based bus ticket booking platform for travel across Bangladesh, built with Laravel 12, React, Inertia.js and MySQL.

> **Status:** in development. The website interface and user accounts are in place; the booking features are planned.

## Features

### Available now
- Home page with hero section, trip search form and popular routes
- Offers, Routes and Contact pages
- Registration, login, logout and password reset (Laravel Breeze)
- User dashboard and profile management

The search, booking and contact forms are interface only for now.

### Planned
- Bus, route and trip management
- Trip search and seat map with a 10-minute seat hold
- Booking and cancellation
- bKash, Nagad or SSLCommerz sandbox payment
- PDF ticket with QR code
- Coupons, reviews, admin panel and reports

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | React 18, Inertia.js 2 |
| Styling | Bootstrap, custom CSS, Tailwind CSS |
| Authentication | Laravel Breeze, Sanctum |
| Database | MySQL |
| Build tools | Vite 7, Composer, npm |

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js 20.19+ or 22.12+, with npm
- MySQL 8.0+ or MariaDB
- Laragon, XAMPP or `php artisan serve`

## Installation

1. Open a terminal in the project folder and install the dependencies:

   ```bash
   composer install
   npm install
   ```

2. Create the environment file and application key. On Windows Command Prompt, use `copy` instead of `cp`.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Create a MySQL database named `gobus`, then set these values in `.env`:

   ```env
   APP_NAME=GoBus
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gobus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Create the tables:

   ```bash
   php artisan migrate
   ```

5. Start the two servers, each in its own terminal:

   ```bash
   php artisan serve
   npm run dev
   ```

6. Visit <http://127.0.0.1:8000>.

To add a test user (`test@example.com`, password `password`), run `php artisan db:seed`. Use this on your local machine only.

## Pages

| URL | Description | Access |
| --- | --- | --- |
| `/` | Home | Public |
| `/offer` | Offers | Public |
| `/routes` | Popular routes | Public |
| `/contact` | Contact form | Public |
| `/login`, `/register` | Sign in and sign up | Guest |
| `/dashboard` | User dashboard | Verified user |
| `/profile` | Profile settings | Logged in |

## Project Structure

```text
app/                  Controllers, middleware and models
database/             Migrations, factories and seeders
public/css/           Bootstrap and custom styles
resources/js/Pages/   React pages
resources/js/Layouts/ Page layouts
routes/               web.php and auth.php
tests/                Feature and unit tests
```

## Screenshots

![Home page](docs/screenshots/home.png)
![Offers](docs/screenshots/offers.png)
![Popular routes](docs/screenshots/routes.png)
![Contact page](docs/screenshots/contact.png)

## Testing

```bash
php artisan test
```

## Author

**Md. Moheuzzaman** (Trainee ID 1207808)
Batch PWAD/USSL-M/73/01, IsDB-BISEW
Course Instructor: Syed Ziaul Habib
Course Consultant: Md. Moshaidul Islam