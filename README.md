# Laravel Inertia Svelte Starter Kit

A starter kit for web applications with **Laravel 13**, **Inertia.js 3**, **Svelte 5** and **Tailwind CSS 4**. It comes with authentication, roles and permissions, user management and a component library, so you can start with the part that makes your project different.

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Svelte-5.x-FF3E00?style=for-the-badge&logo=svelte&logoColor=white" alt="Svelte 5">
  <img src="https://img.shields.io/badge/Inertia.js-3.x-6B46C1?style=for-the-badge&logo=inertia&logoColor=white" alt="Inertia 3">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Spatie_Permission-8.x-2196F3?style=for-the-badge" alt="Spatie Permission 8">
</p>

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Roles and permissions](#roles-and-permissions)
- [Building your application](#building-your-application)
- [Quality checks](#quality-checks)
- [Going to production](#going-to-production)
- [Upgrading an existing project](#upgrading-an-existing-project)

## Features

**Authentication** ([Laravel Fortify](https://laravel.com/docs/fortify))

- Login, registration, password reset and password confirmation
- Two-factor authentication with a QR code and recovery codes
- Email verification, optional
- Registration, email verification and two-factor authentication can be switched on or off in `.env`

**Users, roles and permissions** ([Spatie Laravel Permission](https://spatie.be/docs/laravel-permission))

- User management with search, filters, sorting and pagination
- Role management, and a matrix to choose what each role may do
- Separate areas for admins (`/admin`) and members

**Account**

- Profile and password
- Active browser sessions, with the option to sign out other devices

**Interface**

- 40+ Svelte 5 components, see the [component documentation](resources/js/Components/README.md)
- 5 color themes, responsive and usable with a keyboard
- Error pages, toast notifications, loading and empty states
- Server messages in Indonesian and English

**Security**

- Rate limits on every authentication form
- Security headers and a Content Security Policy
- Deactivated users are signed out immediately
- Changing a password signs out all other devices

## Requirements

- PHP 8.4.1 or newer, with the extensions Laravel needs
- Composer 2.7 or newer
- Node.js 22.13 or newer
- SQLite (default), MySQL 8, MariaDB or PostgreSQL

## Installation

```bash
git clone https://github.com/RobithYusuf/starterkit-inertia-svelte.git my-app
cd my-app
composer setup
composer dev
```

`composer setup` installs the dependencies, creates `.env` with an application key, prepares a SQLite database with demo data, and builds the assets. `composer dev` starts the web server, the queue worker, the log viewer and Vite together. Open <http://localhost:8000>.

### Demo accounts

| Role        | Email                    | Password   |
| ----------- | ------------------------ | ---------- |
| Super admin | `superadmin@example.com` | `password` |
| Admin       | `admin@example.com`      | `password` |
| Member      | `member@example.com`     | `password` |

The seeder also creates 50 members. Demo users are never created when `APP_ENV=production`, unless you set `SEED_DEMO_USERS=true`.

### Using MySQL or PostgreSQL

Change the database settings in `.env`, then run the migrations again:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_app
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
```

## Configuration

All options have a default and are listed in `.env.example`.

| Variable                                              | Default                 | Description                                                |
| ----------------------------------------------------- | ----------------------- | ---------------------------------------------------------- |
| `APP_NAME`, `APP_TAGLINE`                             |                         | Name and tagline shown next to the logo                    |
| `APP_THEME`                                           | `orange`                | `orange`, `blue`, `emerald`, `purple` or `slate`           |
| `APP_LOCALE`                                          | `id`                    | Language of the server messages: `id` or `en`              |
| `APP_TIMEZONE`                                        | `Asia/Jakarta`          | Time zone of the application                               |
| `APP_TERMS_URL`, `APP_PRIVACY_URL`, `APP_SUPPORT_URL` |                         | Links on the authentication pages, hidden when empty       |
| `AUTH_REGISTRATION`                                   | `true`                  | Allow visitors to create an account                        |
| `AUTH_EMAIL_VERIFICATION`                             | `false`                 | Require a verified email address. Needs a working mailer   |
| `AUTH_TWO_FACTOR`                                     | `true`                  | Offer two-factor authentication                            |
| `SEED_DEMO_USERS`                                     | `true` until production | Create the demo accounts when seeding                      |
| `TRUSTED_PROXIES`                                     |                         | IP addresses or CIDR ranges of your reverse proxy, or `*`  |
| `CSP_ENABLED`, `CSP_SOURCES`                          | `true`, empty           | Content Security Policy, and extra origins it should allow |
| `SESSION_DRIVER`                                      | `database`              | The sessions page only works with `database`               |

Emails are written to `storage/logs/laravel.log` until you set `MAIL_MAILER` and the other `MAIL_*` variables.

## Roles and permissions

| Role          | Permissions                                 | Area         |
| ------------- | ------------------------------------------- | ------------ |
| `super-admin` | Everything, including roles and permissions | `/admin`     |
| `admin`       | Dashboard, users, own profile and sessions  | `/admin`     |
| `member`      | Own profile and sessions                    | `/dashboard` |

- Permissions are named `module.action`, for example `user.create`. The permissions the kit itself uses are in `app/Enums/PermissionName.php`.
- Access is checked by permission, not by role. A new role with `dashboard.admin` and `user.view` can open the admin area and see the users.
- Only super admins can manage roles and permissions, or create and change other super admins.

Add a permission by adding a case to `PermissionName`, choosing the roles that get it in `RoleName`, and running the seeder. It can be run again safely and keeps the changes you made in the permission matrix:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

Check it on the server, where it counts:

```php
Route::get('/reports', ReportController::class)->middleware('can:report.view');
```

And hide what the user cannot use in Svelte:

```svelte
<script>
    import Button from '@/Components/UI/Button.svelte';
    import { can } from '@/Utils/auth.js';
</script>

{#if can('report.export')}
    <Button icon="fas fa-download">Export</Button>
{/if}
```

## Building your application

```
app/
├── Actions/Fortify/        Registration and password reset
├── Enums/                  Role and permission names
├── Http/Controllers/       Admin/ for the admin area
├── Http/Requests/          Validation
├── Http/Middleware/        Shared Inertia props, security headers, active users
└── Policies/               Who may change which user
config/starterkit.php       Options of the starter kit
resources/js/
├── Components/             Layouts/, Dashboard/, Shared/ and UI/
├── Pages/                  One file per page
├── Stores/                 Toasts and theme
├── Utils/                  Permissions, tables, dates and formatting
└── navigation.js           The sidebar menu
```

**Add a page.** Create a route and a controller that returns `Inertia::render('Dashboard/Reports')`, add `resources/js/Pages/Dashboard/Reports.svelte`, and add a menu item in `resources/js/navigation.js`. Pages in `Pages/Dashboard` get the dashboard layout automatically. Other pages export their own `layout`, see `Pages/Error.svelte`.

**Add a table.** `UserController@index` and `Pages/Dashboard/Admin/Users/Index.svelte` show the whole pattern: search, filters, sorting, pagination and row actions with `DataTable` and `useTable`.

**Show a message.** Flash it on the server and it appears as a toast. The keys are `success`, `error`, `warning` and `info`:

```php
return to_route('admin.users.index')->with('success', __('User created successfully.'));
```

**Change the colors.** Set `APP_THEME`, or add a preset to `resources/css/app.css` and `resources/js/Stores/themeStore.svelte.js`. To let users choose, call `themeStore.setTheme('blue')`; the choice is remembered in their browser.

## Quality checks

| Command                                  | What it does                                         |
| ---------------------------------------- | ---------------------------------------------------- |
| `composer check`                         | Code style (Pint), static analysis (Larastan), tests |
| `composer lint`                          | Fix the PHP code style                               |
| `composer test`                          | Run the tests                                        |
| `npm run lint`, `npm run lint:fix`       | Check or fix with ESLint                             |
| `npm run format`, `npm run format:check` | Format or check with Prettier                        |
| `npm run check`                          | Check the Svelte components                          |
| `npm run build`                          | Build the assets for production                      |

The same checks run on GitHub for every pull request, see `.github/workflows/ci.yml`.

## Going to production

1. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` and `SESSION_SECURE_COOKIE=true`. Set `TRUSTED_PROXIES` when the application runs behind a proxy or load balancer.
2. Install and build:

    ```bash
    composer install --no-dev --optimize-autoloader
    npm ci && npm run build
    php artisan migrate --force
    php artisan db:seed --class=RolePermissionSeeder --force
    php artisan optimize
    ```

3. Create the first administrator:

    ```bash
    php artisan user:create-super-admin
    ```

4. Keep a queue worker running with `php artisan queue:work`.

## Upgrading an existing project

Projects made with the earlier version (Laravel 12, Inertia 2) need more than new packages:

- PHP 8.4 is now the minimum.
- Svelte pages use `page.props` instead of `$page.props`, and `form.email` instead of `$form.email`.
- `UserAvatar`, `IconInput`, `SelectDropdown` and `Form/Dropdown` were removed. Use `Avatar`, `TextInput` with `icon`, and `Select`.
- The `role:` and `permission:` middleware now come from Spatie, which separates names with `|` instead of a comma: `role:super-admin|admin`.

## License

Open source under the [MIT license](https://opensource.org/licenses/MIT). Created by [RobithYusuf](https://github.com/RobithYusuf).
