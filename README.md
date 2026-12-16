# MealMate — Food & Meal Planner

MealMate is a web-based food and meal planning application developed as the Final Project for **Pemrograman Berbasis Kerangka Kerja (PBKK)**.

The application helps users organize weekly meal plans, manage recipes, monitor kitchen ingredients, generate smart shopping lists, and track food expenses. By integrating meal planning with pantry inventory and unit conversion, MealMate helps users shop more efficiently, reduce unnecessary purchases, and manage their food budget.

**Tech Stack:** Laravel 13 · PHP 8.4 · MySQL/MariaDB · Bootstrap 5 · Chart.js · barryvdh/laravel-dompdf

---

## Demo Video

[![MealMate Demo Video](https://img.youtube.com/vi/dqeKVlqZn7Q/maxresdefault.jpg)](https://youtu.be/dqeKVlqZn7Q)

Watch on YouTube: https://youtu.be/dqeKVlqZn7Q

---

## Project Requirements

| Requirement | Implementation |
|---|---|
| Laravel Framework | Laravel 13 using MVC architecture |
| CRUD (minimum 2 modules) | Recipes & ingredients, Meal Plans, Shopping List, Expenses, Categories (Admin), Users (Admin), Pantry |
| Authentication | Login, Register, Logout, and login rate limiting |
| Multi Role (minimum 2 roles) | Admin and User, protected by role middleware and ownership policies |
| MySQL Database | Database migrations and demo seeders |
| PDF Reports | Meal plan & expense reports (User), user & recipe reports (Admin) |
| Dashboard Statistics | Separate Admin and User dashboards with statistics and charts |
| Search & Filter | Recipes, Shopping List, Expenses, Users, Categories, and Pantry |
| Input Validation | Form Requests and Indonesian validation messages |
| Responsive Design | Bootstrap 5 with responsive sidebar and mobile offcanvas navigation |

---

## Main Features

### 1. Authentication & Multi Role

- User registration, login, and logout.
- Two user roles: Admin and User.
- Role-based access control using middleware.
- Data ownership protection to ensure users can only manage their own data.
- Login rate limiting for additional security.

### 2. Recipe Management

- Create, read, update, and delete recipes.
- Manage recipe ingredients and their quantities.
- Record ingredient prices and automatically calculate estimated recipe costs.
- Upload recipe images.
- Add cooking instructions and serving portions.
- Set recipes as public or private to support recipe sharing.
- Search and filter recipes by category.

### 3. Weekly Meal Planner

- Organize meals for seven days.
- Plan breakfast, lunch, dinner, and snacks.
- Select recipes and adjust serving portions.
- Mark meals as cooked.
- Calculate ingredient requirements based on planned meals.

### 4. My Pantry

My Pantry helps users manage ingredients already available in their kitchens.

Features include:

- Add, view, edit, and delete pantry ingredients.
- Record ingredient quantities and units.
- Set minimum stock thresholds.
- Monitor ingredient availability.
- Record expiration dates.
- Specify storage locations, such as refrigerator, freezer, and kitchen shelves.
- Display automatic stock and expiration statuses.

**Automatic pantry status indicators:**

| Status | Description |
|---|---|
| Safe | Stock is sufficient and ingredient has not expired |
| Low Stock | Quantity has reached the minimum stock threshold |
| Expiring Soon | Ingredient will expire within the next 7 days |
| Expired | Ingredient has passed its expiration date |

### 5. Smart Shopping List

Smart Shopping List integrates the Weekly Meal Planner with My Pantry to calculate the ingredients that actually need to be purchased.

Instead of listing every ingredient required by a recipe, the system compares recipe requirements with the user's existing pantry inventory.

Features include:

- Automatically generate shopping lists from weekly meal plans.
- Retrieve available ingredients from the user's pantry inventory.
- Combine matching ingredient requirements.
- Calculate ingredient shortages after subtracting available stock.
- Automatically exclude ingredients that are already sufficient.
- Convert compatible measurement units before calculating quantities.
- Display estimated shopping costs based on remaining requirements.
- Add shopping items manually.
- Mark items as purchased.
- Record purchased items as expenses.

**Supported unit conversions:**

| Category | Conversion |
|---|---|
| Weight | 1 kg = 1,000 g |
| Weight | 1 g = 1,000 mg |
| Weight | 1 ons = 100 g |
| Volume | 1 liter = 1,000 ml |
| Volume | 1 ml = 1 cc |
| Volume | 1 tablespoon = 15 ml |
| Volume | 1 teaspoon = 5 ml |
| Quantity | 1 dozen = 12 pieces |

The system uses standardized base units to compare compatible quantities. Units from different dimensions, such as grams and milliliters, are not automatically converted.

### 6. Budget & Expense Tracking

- Record food-related expenses.
- Organize expenses by category.
- Filter expenses by date.
- Set and monitor monthly food budgets.
- View estimated and actual spending.
- Record purchased shopping list items as expenses.

### 7. Dashboard Statistics

**User Dashboard**

- Recipe statistics.
- Weekly meal plan summary.
- Shopping progress.
- Monthly budget overview.
- Food expense statistics.
- Charts and recent activities.

**Admin Dashboard**

- User statistics.
- Recipe and category statistics.
- Application activity overview.
- Administrative reports.

### 8. PDF Reports

Generate downloadable PDF reports:

**User Reports**

- Weekly or period-based meal plans.
- Estimated meal and shopping costs.

**Admin Reports**

- User summaries.
- Recipe catalog reports.

---

## Screenshots

**Live demo:** https://mealmate.taile46bc0.ts.net — all screenshots are stored in [`docs/screenshots`](docs/screenshots).

### Guest

| Landing Page | Login |
|---|---|
| ![Landing page](docs/screenshots/01-landing.png) | ![Login](docs/screenshots/02-login.png) |
| **Register** | |
| ![Register](docs/screenshots/03-register.png) | |

### User

| User Dashboard | My Recipes |
|---|---|
| ![User dashboard](docs/screenshots/04-dashboard-user.png) | ![My recipes](docs/screenshots/05-resep.png) |
| **Community Recipes** | **Recipe Detail** |
| ![Community recipes](docs/screenshots/06-resep-komunitas.png) | ![Recipe detail](docs/screenshots/07-detail-resep.png) |
| **Recipe Form (Edit)** | **Weekly Meal Planner** |
| ![Recipe form](docs/screenshots/08-form-resep.png) | ![Meal planner](docs/screenshots/09-meal-planner.png) |
| **My Pantry** | **Pantry Form** |
| ![My pantry](docs/screenshots/10-pantry.png) | ![Pantry form](docs/screenshots/11-form-pantry.png) |
| **Smart Shopping List** | **Expenses** |
| ![Shopping list](docs/screenshots/12-daftar-belanja.png) | ![Expenses](docs/screenshots/13-pengeluaran.png) |
| **Expense Form** | **PDF Report Page** |
| ![Expense form](docs/screenshots/14-form-pengeluaran.png) | ![Report page](docs/screenshots/15-laporan.png) |
| **Profile & Budget** | |
| ![Profile](docs/screenshots/16-profil.png) | |

### Admin

| Admin Dashboard | Manage Users |
|---|---|
| ![Admin dashboard](docs/screenshots/17-dashboard-admin.png) | ![Manage users](docs/screenshots/18-admin-pengguna.png) |
| **Add User Form** | **Manage Categories** |
| ![Add user](docs/screenshots/19-admin-form-pengguna.png) | ![Manage categories](docs/screenshots/20-admin-kategori.png) |
| **All Recipes (Moderation)** | **Admin Reports** |
| ![All recipes](docs/screenshots/21-admin-semua-resep.png) | ![Admin reports](docs/screenshots/22-admin-laporan.png) |

### Mobile View

| Dashboard | Meal Planner | Shopping List |
|---|---|---|
| ![Mobile dashboard](docs/screenshots/23-mobile-dashboard.png) | ![Mobile meal planner](docs/screenshots/24-mobile-meal-planner.png) | ![Mobile shopping list](docs/screenshots/25-mobile-daftar-belanja.png) |

### PDF Reports

| Meal Plan & Cost Report (User) | User Summary (Admin) | Recipe Catalog (Admin) |
|---|---|---|
| ![Meal plan PDF](docs/screenshots/26-pdf-rencana-menu.png) | ![User summary PDF](docs/screenshots/27-pdf-admin-pengguna.png) | ![Recipe catalog PDF](docs/screenshots/28-pdf-admin-resep.png) |

---

## Technology & Architecture

| Component | Technology |
|---|---|
| Backend Framework | Laravel 13 |
| Programming Language | PHP 8.4 |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript |
| UI Framework | Bootstrap 5 |
| Charts | Chart.js |
| PDF Generator | barryvdh/laravel-dompdf |
| Version Control | Git & GitHub |

The application follows Laravel's MVC architecture:

```text
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Policies/
└── Services/
    ├── ShoppingListGenerator.php
    └── UnitConverter.php

database/
├── migrations/
└── seeders/

resources/
└── views/
    ├── admin/
    ├── auth/
    ├── dashboard/
    ├── recipes/
    ├── meal-plans/
    ├── shopping/
    ├── pantry/
    ├── expenses/
    └── reports/

routes/
└── web.php

tests/
├── Feature/
└── Unit/
```

---

## Running Locally

### Requirements

- PHP 8.4 or later.
- Composer.
- MySQL or MariaDB.
- Node.js and npm (for frontend asset compilation).

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/puspitawijayanti/mealmate.git
cd mealmate
```

**2. Install PHP dependencies**

```bash
composer install
```

**3. Create the environment file**

For Windows CMD:

```cmd
copy .env.example .env
```

For PowerShell:

```powershell
Copy-Item .env.example .env
```

**4. Generate the application key**

```bash
php artisan key:generate
```

**5. Create the database**

Create a MySQL database named:

```sql
CREATE DATABASE mealmate;
```

Configure the database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mealmate
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the credentials according to your local environment.

**6. Run database migrations and seeders**

```bash
php artisan migrate --seed
```

**7. Create the storage symbolic link**

```bash
php artisan storage:link
```

**8. Install and compile frontend assets**

```bash
npm install
npm run build
```

**9. Start the Laravel development server**

```bash
php artisan serve
```

Open the application at:

http://localhost:8000

---

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@mealmate.test | password |
| User (Rina Aulia, main demo) | user@mealmate.test | password |
| User (Budi Santoso) | budi@mealmate.test | password |
| User (Dewi Lestari) | dewi@mealmate.test | password |
| User (Fajar Nugroho) | fajar@mealmate.test | password |
| User (Siti Rahmawati) | siti@mealmate.test | password |
| User (Andi Pratama) | andi@mealmate.test | password |
| User (Nadia Putri) | nadia@mealmate.test | password |

These accounts are created by the database seeders for demonstration purposes. Every user account has its own recipes, weekly meal plans (last week to next week), pantry stock, shopping lists, and about six months of expenses.

---

## Testing

The application includes automated tests for application features and unit conversion logic.

Run the complete test suite:

```bash
php artisan test
```

Run Pantry feature tests:

```bash
php artisan test --filter=PantryTest
```

Run unit conversion tests:

```bash
php artisan test --filter=UnitConverterTest
```

The test environment uses a separate MySQL database named `mealmate_test`, as configured in `phpunit.xml`.

Create the testing database before running the tests:

```sql
CREATE DATABASE mealmate_test;
```

**Smart Shopping List conversion examples:**

| Input | Expected Result |
|---|---|
| 0.5 kg | 500 g |
| 1 liter | 1,000 ml |
| 2 dozen | 24 pieces |
| 2 tbsp | 30 ml |

---

## Deployment to VPS

The application can be deployed to an Ubuntu VPS using Nginx, PHP-FPM, MySQL, and Composer.

**Server requirements:**

- Ubuntu Linux.
- PHP 8.4+ with required extensions.
- MySQL or MariaDB.
- Composer.
- Nginx.
- Node.js and npm.

**Basic deployment steps:**

```bash
git clone https://github.com/puspitawijayanti/mealmate.git /var/www/mealmate

cd /var/www/mealmate

composer install --no-dev --optimize-autoloader

cp .env.example .env
```

Configure production environment variables:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mealmate
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Generate the application key and run migrations:

```bash
php artisan key:generate

php artisan migrate --force

php artisan storage:link
```

Build frontend assets:

```bash
npm install
npm run build
```

Optimize Laravel:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Set the appropriate permissions:

```bash
chown -R www-data:www-data storage bootstrap/cache
```

Configure Nginx to point to the Laravel `public/` directory.

**Important:** Do not use demo seeders in production. Configure a production database and administrator account securely.

---

## Project Repository

GitHub: https://github.com/puspitawijayanti/mealmate

**MealMate — Plan Your Meals, Manage Your Pantry, Shop Smarter.**
