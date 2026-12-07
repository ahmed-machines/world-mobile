# World Mobile

A smartphone e-commerce store built with PHP 8 (OOP MVC + PDO) and MySQL/SQLite. Supports English (default) and Arabic with a one-click language switch, dark mode, phone comparison, shopping cart, order tracking, and an admin panel.

## Screenshots

![Home Page](docs/screenshots/01-home.png)
![Shop Dark Mode](docs/screenshots/02-shop-dark.png)
![Product Details](docs/screenshots/03-product-detail.png)
![Admin Dashboard](docs/screenshots/04-admin-dashboard.png)

## What's Inside

- **Storefront:** Search, brand & price filters, offers, pagination, dark/light theme, EN/AR switch.
- **Phone Details & Compare:** Full hardware specs, customer reviews, and side-by-side comparison for up to 3 phones.
- **Cart & Checkout:** AJAX add-to-cart, stock check on checkout inside a DB transaction, printable order invoice.
- **Customer Account:** Sign up/in (bcrypt), profile & password update, order history.
- **Admin Panel (`/admin`):** Sales overview, phone CRUD with image upload, brands, order status updates (restores stock if cancelled), users, and contact messages.

## Run Locally

### Quick run (no MySQL setup needed)
```bash
php -S localhost:8080 -t public
```
Open `http://localhost:8080`. If `.env` isn't set up, it creates and seeds a local SQLite database automatically.

### With XAMPP (Apache + MySQL)
1. Copy the folder into `C:\xampp\htdocs\world-mobile`.
2. Start Apache & MySQL, then import `database/schema.sql` and `database/seed.sql` in phpMyAdmin.
3. Copy `.env.example` to `.env` and adjust DB credentials if needed.
4. Visit `http://localhost/world-mobile/`.

## Demo Logins

- **Admin:** `admin@worldmobile.local` / `Admin@12345`
- **Customer:** `customer@worldmobile.local` / `Customer@123`

## Authors

Built by two partners:
- **Partner 1** — Backend, database & security
- **Partner 2** — Frontend UI, dark mode & responsive layout
