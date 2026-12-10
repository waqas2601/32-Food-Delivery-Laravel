# Zesty — Food Delivery (Laravel)

A complete food-delivery web app with three roles (customer, restaurant owner, admin), cash-on-delivery checkout, live-looking order tracking, ratings and a realistic month of demo data.

## Tech stack
Laravel 13 · PHP 8.3 · MySQL 8 · Blade · Tailwind CSS 3 (Vite) · Alpine.js · Laravel Breeze (auth) · PHPUnit

## Features
**Customer** – browse/search restaurants, cuisine filter + sort, open/closed badge, categorised menu, session cart (one restaurant per cart, with a "start new cart?" prompt), checkout (address, phone, notes, Cash on Delivery), order tracking page that polls for status changes (Placed → Preparing → Out for delivery → Delivered), order history, reorder, cancel while "placed", ratings & reviews on delivered orders.
**Restaurant owner** – dashboard (today's orders, today's income, active orders, 7-day chart), live order list with one-click status advance/cancel, multiple restaurants, menu CRUD with image upload, category creation and an availability toggle.
**Admin** – dashboard (orders, income, users, restaurants, 14-day chart, status breakdown, top restaurants), manage restaurants (hide/delete), users (role change, deactivate, delete), view all orders with search/filter.
**Quality** – server-side validation via Form Requests, CSRF, role middleware + policies (users can't see others' orders), DB transaction with row locks for order placement (prices re-read from the DB), indexes, eager loading, flash messages, empty/loading/error states, custom 403/404/419/500 pages, responsive mobile-first UI.

## Setup
Requirements: PHP 8.2+ (with `pdo_mysql`, `mbstring`, `xml`), Composer, Node 18+, MySQL 8.

```bash
composer install            # install with dev deps: the seeder uses Faker
npm install
cp .env.example .env
php artisan key:generate
# create the databases (names configurable in .env / phpunit.xml)
mysql -u root -e "CREATE DATABASE food_delivery CHARACTER SET utf8mb4; CREATE DATABASE food_delivery_test CHARACTER SET utf8mb4;"
# edit DB_USERNAME / DB_PASSWORD in .env if needed
php artisan migrate --seed  # creates schema + demo data
php artisan storage:link    # needed for uploaded images
npm run dev                 # (or `npm run build` once)
php artisan serve           # in another terminal -> http://localhost:8000
```
`APP_TIMEZONE` in `.env` controls displayed times and open/closed hours (default UTC).

The demo seeder is safe to re-run: `php artisan db:seed --class=DemoSeeder` deletes only users flagged `is_demo` (their restaurants, menus, orders and reviews cascade) and recreates them; real accounts are untouched. SVG placeholder art lives in `public/images` (regenerate with `php artisan demo:images`).

## Demo logins (also shown on the login page)
All demo accounts use the password **`password`**.

| Role | Email |
|---|---|
| Admin | admin@fooddelivery.test |
| Restaurant owner (Bella Napoli, Smokehouse Burger, Casa Taco) | owner@fooddelivery.test |
| Other owners | owner2@fooddelivery.test, owner3@fooddelivery.test |
| Customer (has order history) | customer@fooddelivery.test |
| 14 more customers | e.g. liam.carter@example.com |

## Tests
```bash
php artisan test    # or vendor/bin/phpunit — uses the MySQL database `food_delivery_test`
```
Covers auth & roles, cart, checkout (incl. atomicity), order status flow & authorization, reviews, reorder, owner menu management, admin actions and the seeder.

## Notes
- Demo project: no real payments (COD only), emails are not sent (log mailer).
- "Income" figures exclude cancelled orders.
