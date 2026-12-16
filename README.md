# CampusHub

CampusHub is a student marketplace for buying and selling secondhand items within a campus community. Students can publish listings, search and filter available items, mark their own listings as sold, and report suspicious or inappropriate listings. Administrators can review reports and manage user accounts and product listings.

The application is built with Laravel 12, PHP 8.2, SQLite, Blade, and Tailwind CSS.

> **Project status:** Core marketplace and several security controls are present in the repository. Some security settings still require deployment-time verification, and the administrator workflow does not yet provide full edit access to every record. The staging deployment, VAPT report, and defense/patch log must be completed separately for the course deliverables.

## Project Objectives

- Provide a simple marketplace for campus users.
- Support registration, login, and role-based access for administrators and standard users.
- Allow users to manage their own product listings.
- Allow administrators to review and moderate marketplace activity.
- Include search/filter functionality and an image-upload field as required by the project brief.
- Apply and document security controls before authorized peer-group testing.

## Features

### Standard Users

- Register, log in, and log out.
- Browse available product listings.
- Search listings by product name or description.
- Filter listings by category.
- Create, edit, and delete their own listings.
- Upload a product image in JPG, JPEG, PNG, or WEBP format, up to 2 MB.
- Mark their own listings as sold.
- Report another user's listing using a predefined reason and optional details.

### Administrators

- Access the administrator dashboard.
- View registered users and product listings.
- Delete user accounts, subject to the self-deletion restriction in the application.
- Delete product listings.
- Review reports and mark them as reviewed or dismissed, or delete them.

**Administrator CRUD Limitation:**

The current application provides administrator read and delete functions for product listings and user accounts, but the repository does not currently define administrator edit/update routes for product listings or user accounts.

Reports can have their status updated by an administrator.

Therefore, the requirement that administrators manage all records is not fully satisfied yet. Add admin-only edit/update workflows for the relevant records and test them before claiming full administrator CRUD coverage.

### Product Categories

- Electronics
- Clothing
- Books
- School Supplies
- Accessories
- Others

## Technology Stack

- Laravel 12
- PHP 8.2 or later
- SQLite
- Blade Templates
- Tailwind CSS loaded from its CDN
- Composer

Node.js and npm are not required for the current setup because the project loads Tailwind CSS from a CDN.

## Security Controls Currently Present in the Source Code

The following controls were identified in the repository. Their presence in source code does not replace testing on the deployed staging environment.

| Security Area | Current Implementation | Status / Notes |
|---|---|---|
| Password Storage | User passwords are hashed through Laravel's hashed password cast and `Hash::make`. | Implemented. |
| Password Strength | Registration requires at least 8 characters, mixed-case letters, and numbers. | Implemented baseline. Consider a longer minimum and Laravel's compromised-password check before staging. |
| Role-Based Access Control | An `admin` middleware protects the `/admin` route group. | Implemented. Verify with both standard-user and administrator accounts. |
| Listing Ownership / IDOR | Listing edit, update, delete, and mark-as-sold actions check that the signed-in user owns the listing. | Implemented for these standard-user actions. Add automated tests for attempts to access another user's listing ID. |
| Request Validation | Product fields, search parameters, category IDs, report fields, and image uploads have server-side validation rules. | Implemented for inspected request handlers. Continue validating every new endpoint. |
| SQL Injection Mitigation | The listing search uses Eloquent query-builder conditions rather than concatenating user input into raw SQL. | Present in the inspected search implementation. Avoid raw SQL with interpolated input in future changes. |
| XSS Mitigation | The homepage renders listing content and search input using Blade's escaped `{{ }}` syntax. | Present in the inspected homepage. Review every Blade view and do not render untrusted content using `{!! !!}`. |
| CSRF Protection | State-changing web forms include Laravel's `@csrf` directive and use the web middleware stack. | Implemented in inspected forms. Check every new form and state-changing route. |
| Login Rate Limiting | The login POST route uses `throttle:5,1`, limiting attempts to five per minute. | Implemented. The application also logs rate-limit events. |
| File Upload Validation | Product image uploads are restricted to image files with JPG, JPEG, PNG, or WEBP extensions and a 2 MB maximum. | Implemented. Verify rejected-file behavior and storage permissions on staging. |
| Debug Configuration | `.env.example` sets `APP_DEBUG=false`. | Example setting only. Confirm the actual staging environment also uses `APP_DEBUG=false` and `APP_ENV=production`. |
| Suspicious Activity Logging | The application logs failed logins, exceeded login limits, unauthorized admin access, and blocked attempts to modify another user's listing. | Implemented for these events. Review logs during the defense exercise and protect log files from public access. |

## Security Items to Complete or Verify Before Staging

### 1. Complete Administrator CRUD

Add administrator edit/update routes and controller logic for product listings and user records, as required by the assignment.

Keep those routes behind the `auth` and `admin` middleware.

### 2. Strengthen the Password Policy

The current registration rule requires a minimum of 8 characters, mixed-case letters, and numbers.

Consider increasing the minimum length and enabling Laravel's `uncompromised()` password rule.

Add tests for weak and strong passwords.

### 3. Audit All Blade Templates for XSS

The inspected homepage uses escaped Blade output.

Review the remaining views, especially administrator pages and report details, and ensure untrusted content is never printed unescaped.

### 4. Verify Production Configuration

Set the following configurations before deployment:

- `APP_ENV=production`
- `APP_DEBUG=false`
- HTTPS enabled
- Secure session cookies
- Production-appropriate logging level

The committed `.env.example` is a development template and currently has `APP_ENV=local` and `LOG_LEVEL=debug`. Do not copy those values unchanged into a public deployment.

### 5. Verify Upload Handling

Test valid and invalid file types, oversized files, and upload failures.

Keep uploaded files in the intended storage disk, prevent executable content from being served, and confirm that storage is not writable beyond the application's required paths.

### 6. Add and Run Security-Focused Tests

Include tests for:

- Role restrictions
- Ownership and IDOR attempts
- Validation failures
- Login throttling
- CSRF-protected forms
- XSS payload rendering
- Upload restrictions

Run the test suite with:

```bash
php artisan test
```

Record the results.

### 7. Review Logs During Testing

Confirm that the relevant security events are recorded, that logs do not expose passwords or other secrets, and that access to log files is restricted.

### 8. Deploy and Verify Staging

Add the staging URL below only after deployment.

Confirm that test accounts work, the production configuration is correct, and the deployed application matches the reviewed repository version.

## Project Requirements Coverage

This table reflects the current repository review, not a completed penetration test.

| Assignment Requirement | Current Status | Remaining Work |
|---|---|---|
| Laravel Web Application | Implemented | None for the basic application requirement. |
| Admin and Standard User Roles | Implemented | Verify both roles on staging. |
| Registration and Login | Implemented | Test normal and invalid login flows. |
| Users Manage Their Own Records | Implemented for product listing create, edit, delete, and sold actions. | Add automated ownership/IDOR tests. |
| Admins Manage All Records | Partially Implemented | Add administrator edit/update capability for product and user records where required for full CRUD. |
| Search/Filter Bar | Implemented | Test unusual input and category validation. |
| File-Upload Field | Implemented for product images | Test invalid and oversized uploads on staging. |
| Strong Passwords | Partially Implemented | Consider a longer minimum and compromised-password checks. |
| RBAC and Ownership Checks | Implemented in the inspected routes/controllers | Add and run negative authorization tests. |
| Input Validation and Output Escaping | Implemented in inspected handlers and homepage | Audit every endpoint and Blade view. |
| CSRF Protection | Implemented in inspected web forms | Verify all state-changing forms. |
| Login Rate Limiting | Implemented at five attempts per minute | Verify behavior and event logging on staging. |
| Secure File Uploads | Basic type and size validation implemented | Verify storage handling and rejected-file behavior. |
| `APP_DEBUG=false` | Set in `.env.example` | Confirm the actual staging environment setting. |
| Suspicious Activity Logging | Several security events are logged | Review logs and document detections during testing. |
| Deployed Staging Link | Not documented in the repository | Deploy and add the URL below. |
| Seeded Test Accounts | Seeder creates a standard user and administrator | Set strong staging credentials and share them only through the instructor-approved channel. |
| VAPT Report | Not included in the repository | Complete the report after the authorized peer-group test. |
| Defense and Patch Log | Not included in the repository | Record detected activity, evidence, fixes, and retest results. |

## Requirements

- PHP 8.2 or later
- Composer
- Git
- PHP extensions: `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, and `ctype`
- Internet connection to load Tailwind CSS from the CDN

## Local Installation

### 1. Clone the Repository

```bash
git clone https://github.com/Kylie122/Laravel_2.git
cd Laravel_2
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Create the Environment File and Application Key

macOS, Linux, or Git Bash:

```bash
cp .env.example .env
php artisan key:generate
```

Windows Command Prompt:

```bat
copy .env.example .env
php artisan key:generate
```

### 4. Create the SQLite Database File

macOS, Linux, or Git Bash:

```bash
touch database/database.sqlite
```

Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

### 5. Run Migrations and Seed Development Data

```bash
php artisan migrate --seed
```

The seeder creates the product categories, a standard test user, and an administrator account.

In a local non-production environment, the current seeder uses the password `password` when no seed password environment variables are supplied.

These default credentials are for local development only. Never use them on a public staging or production server.

For staging, set unique strong values for `SEED_USER_PASSWORD` and `SEED_ADMIN_PASSWORD` in the server environment before seeding.

Do not commit real credentials to GitHub or place staging passwords in this public README. Share test credentials with authorized testers through the instructor-approved secure channel.

### 6. Create the Public Storage Link

```bash
php artisan storage:link
```

### 7. Start the Local Development Server

```bash
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

## Default Local Development Accounts

These credentials apply only to a local installation using the current seeder defaults. Change them before any shared or public deployment.

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@campushub.test` | `password` |
| Standard User | `test@example.com` | `password` |

New registrations are assigned the standard-user role.

Do not allow users to choose or submit their own administrator role during registration.

## Using the Application

### Standard User

| Action | Page / Route |
|---|---|
| Browse, search, and filter listings | `/` |
| Register | `/register` |
| Log in | `/login` |
| Create a listing | `/products/create` |
| Edit or delete an owned listing | Listing actions shown to its owner |
| Mark an owned listing as sold | Listing action shown to its owner |
| Report another user's listing | Report action on a listing |

### Administrator

Log in using an administrator account and open `/admin`.

| Action | Page / Route |
|---|---|
| Dashboard | `/admin` |
| View and manage product listings | `/admin/products` |
| View and manage users | `/admin/users` |
| Review reports | `/admin/reports` |

The current administrator workflow supports viewing and deleting product listings and user accounts, plus updating report status.

Administrator editing for product and user records must be added before claiming complete administrator CRUD support.

## Testing

Run the Laravel test suite with:

```bash
php artisan test
```

Before the authorized peer-group test, ensure that the test suite includes and passes checks for:

- Standard users cannot access administrator routes.
- A user cannot edit, delete, or mark another user's listing as sold by changing the record ID.
- Invalid request data is rejected server-side.
- Stored user content is displayed as escaped text rather than executable HTML or JavaScript.
- Invalid and oversized uploads are rejected.
- Login throttling activates after the configured number of failed attempts.
- Security-relevant events are written to application logs.

Record the actual test results.

Do not describe a test as passed unless it has been run.

## Authorized Penetration Testing Rules

CampusHub must only be tested as part of the instructor-authorized exercise and only within the assigned target, scope, and testing window.

- Test only the assigned peer-group staging application.
- Do not test unrelated systems, production services, or accounts outside the approved scope.
- Do not perform denial-of-service testing, destructive database actions, data deletion, or account-lockout attempts.
- Use safe proof-of-concept evidence such as screenshots and relevant logs.
- Do not access, copy, or disclose real personal data. Use the provided test accounts and test records.
- Report findings with severity, affected component, safe reproduction steps, evidence, impact, and recommended remediation.

## Course Deliverables

Complete and update this section before submission.

| Deliverable | Location / Status |
|---|---|
| Hardened Application Repository | This GitHub repository |
| Staging Deployment URL | **Pending:** Add the deployed staging URL here. |
| Seeded Staging Test Accounts | **Pending:** Provide credentials securely to authorized testers; do not publish passwords here. |
| VAPT Report for Assigned Peer System | **Pending:** Attach or link the completed report. |
| Defense and Patch Log | **Pending:** Attach or link the log of detected attacks, evidence, code changes, and retest results. |

## Project Structure

```text
app/
  Http/
    Controllers/       Authentication, product, report, and admin controllers
    Middleware/        Administrator access middleware
  Models/              User, Product, Category, and Report models
bootstrap/              Application and middleware configuration
config/                 Laravel configuration files
database/
  migrations/           Database table definitions
  seeders/              Categories and development test accounts
resources/views/        Blade pages for authentication, listings, and admin screens
routes/web.php          Web routes
storage/                 Logs and uploaded application files
tests/                   Automated tests
```

## Source-Code References for the Security Review

The following files contain the main controls described above:

- [`routes/web.php`](https://github.com/Kylie122/Laravel_2/blob/main/routes/web.php): Route groups, administrator middleware, and login throttling.
- [`AuthController.php`](https://github.com/Kylie122/Laravel_2/blob/main/app/Http/Controllers/AuthController.php): Registration password validation, password hashing, session regeneration, and failed-login logging.
- [`ProductController.php`](https://github.com/Kylie122/Laravel_2/blob/main/app/Http/Controllers/ProductController.php): Listing validation, image upload validation, ownership checks, and blocked ownership-attempt logging.
- [`AdminController.php`](https://github.com/Kylie122/Laravel_2/blob/main/app/Http/Controllers/AdminController.php): Administrator listing, user, and report management.
- [`AdminMiddleware.php`](https://github.com/Kylie122/Laravel_2/blob/main/app/Http/Middleware/AdminMiddleware.php): Administrator role enforcement and unauthorized-access logging.
- [`bootstrap/app.php`](https://github.com/Kylie122/Laravel_2/blob/main/bootstrap/app.php): Administrator middleware alias and login-rate-limit event logging.
- [`.env.example`](https://github.com/Kylie122/Laravel_2/blob/main/.env.example): Example environment and debug/logging settings.
- [`welcome.blade.php`](https://github.com/Kylie122/Laravel_2/blob/main/resources/views/welcome.blade.php): Homepage search form and escaped listing output.

## Troubleshooting

| Problem | Suggested Fix |
|---|---|
| `could not find driver` | Enable `pdo_sqlite` in the active `php.ini` file, then restart the terminal or PHP server. |
| Category dropdown is empty | Run `php artisan db:seed`. |
| Uploaded images do not appear | Run `php artisan storage:link` and confirm the public storage disk is configured. |
| Page has no styling | Tailwind CSS is loaded from a CDN; check the internet connection. |
| `403 Unauthorized access` on `/admin` | Confirm that the account has the administrator role. |
| `429 Too Many Requests` on login | The login rate limit has been reached. Wait for the limit window to reset. |
| `419 Page Expired` | Refresh the page and submit the form again. |

> **Warning:** `php artisan migrate:fresh --seed` drops existing tables and deletes all database records before recreating them. Use it only on a disposable local database, never on staging or production data.

## Project Information

- **Project Name:** CampusHub
- **Project Type:** Laravel Student Marketplace
- **Repository:** https://github.com/Kylie122/Laravel_2
