# GramSetu — Hostinger deployment target

Production hostname: https://gramsetu.luckydubey.in

## Confirmed subdomain folder

Hostinger subdomain document root supplied by the owner: `public_html/gramsetu`.

Keep the Laravel application source OUTSIDE that public web root. Recommended layout (adjust the private path to the actual Hostinger home directory):

```text
domains/luckydubey.in/
├── gramsetu_app/              # private Laravel project root
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── storage/
│   ├── vendor/
│   ├── .env                   # server only; never public or committed
│   └── artisan
└── public_html/
    └── gramsetu/              # subdomain document root
        ├── index.php
        ├── .htaccess
        └── assets...
```

Copy the CONTENTS of `NutriBasket-AdminPanel/public/` into `public_html/gramsetu/`, not the Laravel project root. Edit `public_html/gramsetu/index.php` so the framework paths point to the private sibling directory:

```php
require __DIR__.'/../../gramsetu_app/vendor/autoload.php';
$app = require_once __DIR__.'/../../gramsetu_app/bootstrap/app.php';
```

Also change the maintenance-file check to:

```php
if (file_exists(__DIR__.'/../../gramsetu_app/storage/framework/maintenance.php')) {
    require __DIR__.'/../../gramsetu_app/storage/framework/maintenance.php';
}
```

The relative path above assumes `gramsetu_app` is a sibling of `public_html` under `domains/luckydubey.in/`. Verify with `pwd`; adjust the relative path if Hostinger's actual folder layout differs. Never put `.env`, `vendor`, `storage`, `app`, or the Laravel project root inside `public_html/gramsetu`.

## Hosting requirements

- PHP 8.2 or newer (Composer requirement in this repository) and the required PHP extensions.
- MySQL database.
- Composer 2 over Hostinger SSH/Terminal, or build production dependencies elsewhere and upload them.
- HTTPS enabled for the subdomain.
- Writable Laravel `storage` and `bootstrap/cache` directories.

Hostinger's Business plan documentation says Composer 2 is available over SSH on Business hosting. Verify actual account access and PHP extensions in hPanel before deployment.

## Laravel deployment

1. Enable SSH in hPanel if available. Confirm the PHP runtime is 8.2+ and required extensions are enabled.
2. Upload/clone the Laravel project into the private `gramsetu_app` directory described above.
3. Run `composer2 install --no-dev --optimize-autoloader` from the private project root (or use `composer install --no-dev --optimize-autoloader` if Composer 2 is exposed under that name).
4. Create a private server-side `.env` from `.env.example`. Generate a unique key on the server with `php artisan key:generate`. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://gramsetu.luckydubey.in`, and Hostinger MySQL credentials only in this file.
5. Copy the contents of the Laravel `public/` folder into `public_html/gramsetu/` and update `index.php` paths as above.
6. Grant write access to `storage` and `bootstrap/cache`. Run `php artisan config:cache`; only cache routes after confirming compatibility.
7. Back up and verify the target database before running `php artisan migrate --force`.
8. If scheduled features are enabled, configure Hostinger cron to run `php /absolute/path/to/gramsetu_app/artisan schedule:run` every minute.
9. If public storage uploads are used, create the storage symlink from `public_html/gramsetu/storage` to the private app's `storage/app/public` directory, using the actual absolute paths.

## First Super Admin

After the database migrations are complete, run the interactive command from the private Laravel project directory:

```bash
php artisan gramsetu:make-super-admin
```

Enter the administrator's name, contact phone, email, and a new password when prompted. The password is entered invisibly and must be confirmed. The command creates/updates the role-1 Super Admin used by the existing Admin Panel login flow; it does not create a hardcoded demo account.

## Customer app API

The Flutter app defaults to `https://gramsetu.luckydubey.in`. Override at build time with `--dart-define=API_BASE_URL=https://your-api-host`.

## Security and release gate

- Keep the GitHub repository private while any previously exposed credentials or signing material are being rotated.
- Never commit/upload a real `.env`, Android signing keystore, keystore password file, Firebase service-account JSON, or production credentials.
- Credentials/signing keys previously committed to a public repository must be rotated/replaced. Deleting them from the latest branch does not purge Git history.
- Provision the first Super Admin only after verifying the production database schema and role requirements. Do not restore legacy demo admin credentials.
- Verify customer registration/login, catalog/search, cart, checkout, payment callbacks, order placement/tracking, notifications, and Admin authentication before production traffic.

This is a deployment runbook, not confirmation that hosting has been configured or the application deployed.
