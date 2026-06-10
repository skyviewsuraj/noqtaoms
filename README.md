# Laravel Order Management System

## Requirements
- PHP >= 8.2
- Composer
- MySQL 8.0+
- Node.js & NPM

## Installation

```bash
# 1. Create new Laravel project
composer create-project laravel/laravel oms-app
cd oms-app

# 2. Install required packages
composer require spatie/laravel-permission
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf
composer require intervention/image

# 3. Copy all source files from this package into your project

# 4. Configure .env
cp .env.example .env
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 5. Generate key
php artisan key:generate

# 6. Publish vendor assets
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# 7. Run migrations and seeders
php artisan migrate --seed

# 8. Create storage link
php artisan storage:link

# 9. Install frontend dependencies
npm install && npm run build

# 10. Serve
php artisan serve
```

## Default Credentials
- Super Admin: admin@admin.com / password
- Admin: admin2@admin.com / password
- Manager: manager@admin.com / password
- Operator: operator@admin.com / password
