# PetCare

PetCare is a PHP MVC web application for pet owners to manage pet records and book veterinary or grooming appointments. Staff manage appointment status; administrators manage accounts and review an audit trail.

## Technologies and requirements

- PHP 8.0 or newer, with PDO MySQL enabled
- MySQL 5.7+ or MariaDB 10.4+
- Apache with `mod_rewrite` and `.htaccess` enabled (XAMPP includes these)
- HTML5, CSS3, and vanilla JavaScript

No Composer or NPM install is required.

## XAMPP setup

1. Copy the project folder under `C:\xampp\htdocs`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`, create/select the `petcare_db` database, and import `database/database.sql`.
4. For an existing database, apply any not-yet-applied migrations in `database/` once, in date order. Do not reapply an `ALTER TABLE` migration that has already run.
5. Set `PETCARE_BASE_URL` to the URL of this project's `public` directory. For example, when installed at `C:\xampp\htdocs\petcare-v9`, use `http://localhost/petcare-v9/public`. The default in `config/config.php` matches the original development folder and must be changed for a different folder.
6. Configure the database environment variables below for the Apache/PHP process, or edit the fallback values in `config/config.php` for a local-only setup. Use a dedicated database user with only this database's required privileges outside local development.
7. Visit the configured base URL. Apache must allow overrides so the root `.htaccess` can route page requests.

### Database settings

Supported environment variables are `PETCARE_DB_HOST`, `PETCARE_DB_NAME`, `PETCARE_DB_USER`, `PETCARE_DB_PASS`, and `PETCARE_DB_CHARSET`. Example placeholders (replace them; do not commit real credentials):

```text
PETCARE_DB_HOST=127.0.0.1
PETCARE_DB_NAME=petcare_db
PETCARE_DB_USER=<database-user>
PETCARE_DB_PASS=<database-password>
PETCARE_DB_CHARSET=utf8mb4
PETCARE_BASE_URL=http://localhost/<project-folder>/public
```

The current local fallbacks are `localhost`, `petcare_db`, `root`, and an empty password for a standard XAMPP installation. Production must use a private password and must set `DEBUG_MODE` to `false` (the shipped default).

## Running locally

With Apache and MySQL running, open `http://localhost/<project-folder>/public/`. The project routes page requests through `public/index.php`; CSS, JavaScript, and the JSON endpoints are served from their existing directories. Use the login screen for owner, staff, or admin access. Account provisioning is restricted to an administrator; create the initial administrator through a controlled database bootstrap using a PHP `password_hash()` result rather than storing a plaintext password.

## Project structure

```text
app/controllers/  Form/action handlers
app/models/       PDO-backed domain models
app/views/        Page templates and shared layout
api/              JSON search and appointment availability endpoints
config/           Site, environment, and database configuration
core/             Bootstrap, database, auth, CSRF, and activity logging
database/         Schema, seed data, and migrations
public/           Front controller and CSS/JavaScript assets
storage/logs/     Private PHP error and activity logs (created as needed)
```

## Main routes and APIs

Page URLs use the `BASE_URL` prefix (the configured `/public` URL), for example:

- Public: `/index.php`, `/services.php`, `/calendar.php`, `/login.php`
- Owner: `/dashboard.php`, `/owner-profile.php` (edit contact details and change password), `/owner-pets.php`, `/owner-pet-form.php`, `/book.php`, `/owner-appointments.php`
- Staff: `/staff-pets.php`, `/staff-appointments.php`
- Admin: `/admin-pets.php`, `/admin-users.php`, `/admin-appointments.php`, `/admin-activity.php`
- POST actions: `/appointment-action.php`, `/pet-action.php`, `/status-action.php`, `/user-action.php`; login/account forms post to `/login.php`
- JSON GET endpoints: `/api/search.php?q=<text>&type=users|pets|appointments` (admin only) and `/api/check_availability.php?date=YYYY-MM-DD`

Availability returns JSON with `ok`, `date`, `available`, and `message`. Search returns matching record IDs and requires an active admin session.

## Roles

- **Owner:** manages their own pets, books and cancels their appointments, and views their dashboard.
- **Staff:** views appointment work and confirms, completes, or cancels appointments according to the allowed status transitions.
- **Admin:** manages user activation, appointment status, provisions accounts, views management pages, and reads the activity log.

## Security and logs

Forms use session CSRF tokens; pet and appointment writes validate ownership; database queries use prepared statements; passwords are hashed; sessions use HttpOnly and SameSite cookies, set Secure on HTTPS, and regenerate IDs at login. Admin-only pages and search enforce role and active-account checks. The audit log is JSON Lines at `storage/logs/activity.log`, outside `public`; application errors go to `storage/logs/application.log`. Root `.htaccess` denies HTTP access to `storage/`. Keep this directory writable by PHP and private, and rotate/archive logs as part of server operations. Set `DEBUG_MODE` to true only on a private development machine.

## Troubleshooting

- **Database connection unavailable:** confirm MySQL is running, the database/schema is imported, and the `PETCARE_DB_*` values match the PHP/Apache environment.
- **404 or CSS/JavaScript missing:** check `PETCARE_BASE_URL`, Apache `mod_rewrite`, and `AllowOverride All`; the base URL must point at this project's `public` directory.
- **403 on a form:** reload the form to obtain a fresh session/CSRF token and ensure browser cookies are enabled.
- **Admin page redirects to login:** sign in using an active admin account; staff and owner sessions cannot access admin tools.
- **No audit rows:** successful admin/staff write actions are logged from this release onward; older actions are not reconstructed. Confirm PHP can write to `storage/logs/`.
- **Check details:** inspect `storage/logs/application.log` locally or through a protected server console. Do not display or publish the log file or database credentials.

## Test plan
### LOGIN VALIDATION 
<img width="1894" height="923" alt="image" src="https://github.com/user-attachments/assets/dcc4ec0d-2cb6-4f00-9790-46a83f957dc5" />
### REGISTER VALIDATION 
<img width="1916" height="867" alt="image" src="https://github.com/user-attachments/assets/20d8b1c5-45ac-4aeb-a716-8819d326f613" />



See [TEST_PLAN.md](TEST_PLAN.md) for executable manual scenarios and current test status. Scenarios are marked NOT TESTED until run against a configured database and web server.
