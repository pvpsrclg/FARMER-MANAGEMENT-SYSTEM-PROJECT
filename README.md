# Farmer Management System (Farmer-Dealer Marketplace)

A role-based web platform built with **PHP** and **PostgreSQL** where farmers list their produce and dealers browse and order directly, without middlemen. Admins manage users, products, orders, and view reports.

## Features

**Farmer**
- Add and manage products (vegetables, fruits, grains, milk) with image upload
- View incoming orders and update their status
- Track earnings
- Message dealers and get support

**Dealer**
- Browse the marketplace and place orders
- Track own orders
- Contact farmers and raise support requests

**Admin**
- Manage users (edit, delete), products, and orders
- Dashboard with reports: total earnings, orders, users, and products
- View all earnings and transactions

**Security**
- Passwords hashed with bcrypt (`password_hash` / `password_verify`)
- Session-based login with role-based access control
- Prepared statements (`pg_prepare`, `pg_query_params`) to prevent SQL injection
- Image uploads validated by type and size, saved under random names
- Database credentials loaded from environment variables, not stored in code

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8+ |
| Database | PostgreSQL |
| Frontend | HTML, CSS |

## Database

10 tables: `users`, `products`, `orders`, `order_items`, `payments`, `transactions`, `earnings`, `messages`, `replies`, `support`. The schema is in `farmer_market.sql`.

## Setup

1. Install PHP 8+ (with the `pgsql` extension) and PostgreSQL.
2. Create the database and import the schema:
   ```bash
   createdb farmer_market
   psql -d farmer_market -f farmer_market.sql
   ```
3. Copy `.env.example` to `.env` and fill in your database details:
   ```bash
   cp .env.example .env
   ```
4. Create the `assets/` folder for uploaded product images:
   ```bash
   mkdir -p assets
   ```
5. Start the app:
   ```bash
   php -S localhost:8000
   ```
6. Open `http://localhost:8000/login.php`.

To create an admin user, generate a password hash and insert it:
```bash
php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT);"
```
```sql
INSERT INTO users (name, username, email, password, role)
VALUES ('Admin', 'admin', 'admin@example.com', '<paste hash here>', 'admin');
```

## Project Structure

```
login.php, signup.php, logout.php      Authentication
farmer_dashboard.php, add_product.php  Farmer pages
dealer_dashboard.php, marketplace.php  Dealer pages
admin_*.php, reports.php               Admin pages
messages.php, support.php              Messaging and support
db.php                                 Database connection (reads .env)
farmer_market.sql                      Database schema
```

## Future Improvements

- Add CSRF protection to forms
- Add search and filters on the marketplace
- Online payment integration
- Charts on the admin dashboard

## Author

Nirmal Nikhil, Nashik, India
