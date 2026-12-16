# CampusHub

**CampusHub is a student marketplace for buying and selling secondhand items inside your campus community.**

Students often have things they no longer need (textbooks, school supplies, gadgets, clothes) while other students on the same campus are looking for exactly those things, usually at a lower price. CampusHub gives them one place to list, find, and report items, so trading stays among classmates instead of scattered across group chats.

Built with Laravel 12, PHP 8.2, SQLite, Blade, and Tailwind CSS.

---

## How it works

1. A student **registers** and logs in.
2. They **post a listing** with a name, description, price, category, and an optional photo.
3. Other students **browse, search, and filter** by category to find what they need.
4. Buyer and seller arrange the meet-up themselves (CampusHub is a listing board, it does not process payments).
5. The seller **marks the item as sold**, and it disappears from the public listings.
6. If a listing looks fake or inappropriate, any logged-in user can **report** it, and an **administrator** reviews it.

## Features

### Students (standard users)
- Register, log in, and log out
- Browse all available products on the homepage
- Search by product name or description
- Filter by category
- Create, edit, and delete their own listings
- Upload a product image (JPG, JPEG, PNG, or WEBP, up to 2 MB)
- Mark a listing as sold
- Report a listing (reasons: Fake Listing, Scam, Inappropriate Content, Prohibited Item, Other)

### Administrators
- Admin dashboard
- View and delete users
- View and delete any product listing
- Review reports: mark as reviewed or dismissed, or delete them

### Product categories
Electronics, Clothing, Books, School Supplies, Accessories, Others

## Security features
- Passwords are hashed
- Role-based access control (`admin` middleware protects all `/admin` routes)
- Ownership checks: users can only edit, delete, or mark as sold their own listings
- Server-side input validation on forms
- CSRF protection on forms
- Login rate limiting (5 attempts per minute)
- Image upload validation (file type and size)

---

## Requirements

- **PHP 8.2 or higher** with the `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, and `ctype` extensions enabled
- **Composer**
- **Git**
- An **internet connection** when viewing the site, because the pages load Tailwind CSS from a CDN

Node.js and npm are **not** needed to run the project.

## Installation

### 1. Clone the repository
```bash
git clone https://github.com/Kylie122/Laravel_2.git
cd Laravel_2
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Create the environment file and app key
```bash
cp .env.example .env
php artisan key:generate
```
On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

### 4. Create the SQLite database file
The project uses SQLite, so the database is just one file.

```bash
# macOS / Linux / Git Bash
touch database/database.sqlite
```
```powershell
# Windows PowerShell
New-Item database/database.sqlite -ItemType File
```

### 5. Create the tables and starter data
```bash
php artisan migrate --seed
```
This creates all tables and adds:
- the six product categories
- a test student account
- an administrator account

### 6. Link the storage folder (needed for product images)
```bash
php artisan storage:link
```

### 7. Start the app
```bash
php artisan serve
```
Open **http://127.0.0.1:8000** in your browser.

---

## Default accounts (development only)

| Role  | Email                  | Password   |
|-------|------------------------|------------|
| Admin | `admin@campushub.test` | `password` |
| User  | `test@example.com`     | `password` |

You can also create your own student account from the **Register** page.

> These accounts are for local development only. Change the passwords before putting the site anywhere public.

### Making an existing user an admin
New registrations are always standard users. To promote someone:

```bash
php artisan tinker
```
```php
\App\Models\User::where('email', 'student@example.com')->update(['role' => 'admin']);
exit
```

---

## Using CampusHub

### As a student
| I want to...            | Where                                                        |
|-------------------------|--------------------------------------------------------------|
| Browse and search items | Homepage `/`                                                 |
| Sign up / log in        | `/register`, `/login`                                        |
| Sell something          | Log in, then open `/products/create`                         |
| Edit or delete a listing| Use the edit/delete buttons on your own listing              |
| Mark an item as sold    | Use the sold button on your own listing                      |
| Report a listing        | Use the report button on a listing while logged in           |

### As an administrator
Log in with an admin account and open **`/admin`**.

| Page             | URL               |
|------------------|-------------------|
| Dashboard        | `/admin`          |
| Manage products  | `/admin/products` |
| Manage users     | `/admin/users`    |
| Review reports   | `/admin/reports`  |

---

## Project structure

```
app/
  Http/Controllers/
    AuthController.php      register, login, logout
    ProductController.php   browse, create, edit, delete, mark as sold
    ReportController.php    submit a report on a listing
    AdminController.php     admin dashboard, users, products, reports
  Http/Middleware/
    AdminMiddleware.php     blocks non-admins from /admin routes
  Models/                   User, Product, Category, Report
database/
  migrations/               users, categories, products, reports, user roles
  seeders/                  categories, test user, admin user
resources/views/
  auth/                     login and register pages
  products/                 create and edit listing pages
  admin/                    dashboard, products, users, reports
  welcome.blade.php         public homepage with search and filters
routes/web.php              all application routes
```

## Troubleshooting

| Problem | Fix |
|---------|-----|
| `could not find driver` | Enable the `pdo_sqlite` extension in your `php.ini`, then restart the terminal. |
| The category dropdown is empty | The seeder did not run. Run `php artisan db:seed`. |
| Uploaded images do not show | Run `php artisan storage:link`. |
| The page has no styling | Tailwind loads from a CDN, so check your internet connection. |
| `403 Unauthorized access` on `/admin` | Your account is not an admin. See "Making an existing user an admin" above. |
| `429 Too Many Requests` on login | Too many failed attempts. Wait one minute and try again. |
| `419 Page Expired` | Refresh the page and try again. |
| Want a clean database | Run `php artisan migrate:fresh --seed`. This deletes all data. |

## Project

CampusHub: Student Marketplace
