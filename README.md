# Shiv Durga Mandir — Donation & Expense Management

A Laravel application to manage temple donations and expenses with a monthly dashboard, filtering, and admin authentication.

## Features

- **Dashboard** — Monthly summary of donations, expenses, and net balance
- **Donations** — Record donor details, amount, category, payment method, and receipt number
- **Expenses** — Track temple expenses by category with vendor details
- **Filters** — Search and filter by date range and category
- **Authentication** — Secure login via Laravel Breeze

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm (for frontend assets)
- MySQL (via XAMPP) or SQLite

## Setup (XAMPP)

### 1. Install dependencies

```bash
composer install
npm install
npm run build
```

### 2. Configure database

For **MySQL** (recommended with XAMPP), update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shiv_durga_mandir
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in phpMyAdmin:

```sql
CREATE DATABASE shiv_durga_mandir;
```

For **SQLite** (default), the project is ready — no changes needed.

### 3. Run migrations & seed

```bash
php artisan migrate --seed
```

### 4. Start the application

**Option A — XAMPP Apache**

Point your browser to: `http://localhost/ShivDurgaMandir/public`

**Option B — Laravel dev server**

```bash
php artisan serve
```

Then open: `http://127.0.0.1:8000`

## Default Login

| Field    | Value                        |
|----------|------------------------------|
| Email    | admin@shivdurgamandir.com    |
| Password | password                     |

Change the password after first login via **Profile**.

## Donation Categories

General, Pooja/Ritual, Festival, Building Fund, Annadanam, Other

## Expense Categories

Utilities, Maintenance, Priest/Staff Salary, Festival, Pooja Supplies, Charity, Other

## Payment Methods

Cash, UPI, Cheque, Bank Transfer

Categories and payment methods can be customized in `config/temple.php`.
