
# CampusHub

CampusHub is a student marketplace web application built with Laravel. It allows students to buy and sell secondhand products within their campus community.

## Features

### Standard Users
- Register and log in
- Browse available products
- Search and filter product listings
- Create, edit, and delete their own listings
- Upload product images
- Mark products as sold
- Report inappropriate listings

### Administrators
- Admin dashboard
- Manage users
- Manage all product listings
- View submitted reports
- Review or dismiss reports
- Delete reports and inappropriate product listings
- View pending report counts

### Security Features
- Password hashing
- Role-based access control
- Product ownership verification
- Input validation
- CSRF protection
- Login rate limiting
- Suspicious login activity logging
- Secure file upload validation

## Technologies Used
- Laravel 12
- PHP 8.2
- SQLite
- Blade
- Tailwind CSS

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/Kylie122/Laravel_2.git
   ```

2. Enter the project directory:
   ```bash
   cd Laravel_2
   ```

3. Install dependencies:
   ```bash
   composer install
   ```

4. Create your environment file:
   ```bash
   cp .env.example .env
   ```

5. Generate the application key:
   ```bash
   php artisan key:generate
   ```

6. Create an empty SQLite database file at `database/database.sqlite`.

7. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```

8. Create the storage link:
   ```bash
   php artisan storage:link
   ```

9. Start the development server:
   ```bash
   php artisan serve
   ```

## Project
CampusHub - Student Marketplace
