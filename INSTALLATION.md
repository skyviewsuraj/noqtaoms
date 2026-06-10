# Laravel OMS — Complete Installation Guide

## Prerequisites
- PHP 8.2+
- Composer 2.x
- MySQL 8.0+
- Node.js 18+ & NPM

---

## Step 1: Create New Laravel Project

```bash
composer create-project laravel/laravel oms-app
cd oms-app
```

---

## Step 2: Copy Source Files

Copy all files from this package into your Laravel project root, respecting folder structure:

```
app/
  Http/
    Controllers/Admin/    ← All admin controllers
    Requests/             ← Form request classes
  Models/                 ← All model files
  Providers/
    AppServiceProvider.php
  Exports/
    OrdersExport.php

database/
  migrations/             ← All migration files
  seeders/
    DatabaseSeeder.php

resources/views/
  admin/
    layouts/app.blade.php
    dashboard.blade.php
    users/
    roles/
    products/
    drivers/
    orders/
    reports/
    settings/
  auth/
    login.blade.php

routes/
  web.php

config/
  permission.php (optional, or publish from vendor)
```

---

## Step 3: Install Required Packages

```bash
composer require spatie/laravel-permission:^6.3
composer require maatwebsite/excel:^3.1
composer require barryvdh/laravel-dompdf:^2.2
composer require intervention/image:^3.3
```

---

## Step 4: Configure Environment

```bash
cp .env.example .env
```

Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=oms_db        ← create this database first
DB_USERNAME=root
DB_PASSWORD=your_password

APP_TIMEZONE=Asia/Kolkata
```

Create the database in MySQL:
```sql
CREATE DATABASE oms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## Step 5: Generate Application Key

```bash
php artisan key:generate
```

---

## Step 6: Publish Vendor Assets

```bash
# Spatie Permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# DomPDF
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

---

## Step 7: Run Migrations & Seeders

```bash
php artisan migrate --seed
```

This creates all tables and inserts:
- ✅ 4 Roles: Super Admin, Admin, Manager, Operator
- ✅ 20 Permissions across all modules
- ✅ 4 Demo users
- ✅ Sample products, categories, drivers
- ✅ 20 sample orders with items
- ✅ Default settings

---

## Step 8: Create Storage Link

```bash
php artisan storage:link
```

---

## Step 9: Set Permissions (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
```

---

## Step 10: Start Development Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## Default Login Credentials

| Role        | Email                  | Password |
|-------------|------------------------|----------|
| Super Admin | admin@admin.com        | password |
| Admin       | admin2@admin.com       | password |
| Manager     | manager@admin.com      | password |
| Operator    | operator@admin.com     | password |

---

## Module Feature Summary

### ✅ Module 1 — User Management
- DataTables listing with server-side processing
- Create, Edit, View, Delete users
- Activate / Deactivate toggle
- Role assignment
- Strong password validation

### ✅ Module 2 — Roles & Permissions
- Spatie Laravel Permission integration
- Create, edit, delete roles
- Permission matrix by module
- 4 default roles pre-configured

### ✅ Module 3 — Product Management
- Product listing with image, category filter
- Full CRUD with image upload
- Active/Inactive status
- Product search API for order form

### ✅ Module 4 — Driver Management
- Driver listing with order count
- Full CRUD with photo upload
- Profile page with order history

### ✅ Module 5 — Order Management
- Dynamic product row addition
- Auto-calculated totals with JS
- Auto-generated order numbers
- Order status workflow
- KOT generation (print-friendly thermal layout)
- PDF KOT download via DomPDF

### ✅ Module 6 — Reports
- Driver-wise order report
- Date range + driver filter
- Excel export (maatwebsite/excel)
- PDF export (DomPDF, landscape A4)
- CSV export (streaming)

### ✅ Module 7 — Settings
- Website name, logo, favicon
- Contact info
- Theme color customization (CSS variables)
- Dynamic application of all settings

### ✅ Dashboard
- 5 stat cards
- Monthly orders bar+line chart (Chart.js)
- Driver-wise doughnut chart
- Recent orders table

---

## Architecture Notes

- **Pattern**: MVC with Form Request Validation
- **Auth**: Laravel built-in authentication
- **Permissions**: Middleware via `abort_unless(can(...), 403)` on all controller actions
- **Soft Deletes**: Users, Products, Drivers, Orders
- **Audit Fields**: `created_by`, `updated_by` on all key tables
- **Caching**: Settings cached with `Cache::rememberForever`
- **AJAX**: DataTables server-side, delete confirmations via SweetAlert2
- **Export**: Excel/CSV/PDF respect all active filters

---

## Troubleshooting

**Permission denied on storage:**
```bash
chmod -R 777 storage bootstrap/cache
```

**Class not found after copying files:**
```bash
composer dump-autoload
```

**Spatie permission cache issues:**
```bash
php artisan permission:cache-reset
```

**Fresh start:**
```bash
php artisan migrate:fresh --seed
```
