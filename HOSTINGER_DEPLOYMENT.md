# GramSetu — Hostinger deployment target

Production hostname: https://gramsetu.luckydubey.in

## Hosting requirements
- PHP 8.2 or newer with the PHP extensions required by Laravel 10 and this project's Composer dependencies.
- MySQL database.
- Composer 2, preferably through Hostinger SSH/Terminal. If SSH/Composer is unavailable on this plan, build dependencies locally/CI and upload the deployment artifact.
- HTTPS enabled for the subdomain.
- Writable Laravel storage and bootstrap/cache directories.

## Laravel deployment
1. Point the subdomain document root to `NutriBasket-AdminPanel/public`. Never expose the Laravel project root, `.env`, `vendor`, or storage directories to the web.
2. Upload the AdminPanel project and install production dependencies with `composer install --no-dev --optimize-autoloader`. Create a private server-side `.env` from `.env.example`.
3. Generate a unique key on the server with `php artisan key:generate`. Set the Hostinger MySQL database name, username and password only in the server-side `.env`.
4. Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://gramsetu.luckydubey.in`.
5. Grant write access to `storage` and `bootstrap/cache`. Run `php artisan config:cache`; run route caching only after confirming routes are cache-compatible.
6. Back up and verify the target database before running `php artisan migrate --force`.
7. If scheduled features are enabled, configure Hostinger cron to run `php /absolute/path/to/NutriBasket-AdminPanel/artisan schedule:run` every minute.

## Customer app API
The Flutter app defaults to `https://gramsetu.luckydubey.in`. Override at build time with `--dart-define=API_BASE_URL=https://your-api-host`.

## Security and release gate
- Never commit/upload a real `.env`, Android signing keystore, keystore password file, Firebase service-account JSON, or production credentials.
- Credentials/signing keys previously committed to a public repository must be rotated/replaced. Deleting them from the latest branch does not purge Git history.
- Provision the first Super Admin through a one-time environment-driven process only after verifying the production database schema and role requirements. Do not use legacy demo admin credentials.
- Verify customer registration/login, catalog/search, cart, checkout, payment callbacks, order placement/tracking, notifications, and Admin authentication before production traffic.

This is a deployment runbook, not confirmation that hosting has been configured or the application deployed.
