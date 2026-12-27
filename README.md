# ZenithaLMS

An open-source learning management system built with Laravel 12, Blade, Tailwind CSS and Alpine.js.

## What it does

- **Courses:** searchable catalog, enrollment, lessons, progress tracking and a course builder
- **Ebooks, blog and virtual classes**
- **Dashboards** for students, instructors, organizations and administrators
- **Accounts:** roles, email verification, password reset and two-factor authentication
- **Several organizations**, each with its own database (`stancl/tenancy`)
- **REST API** with Laravel Sanctum tokens

## Known limits

- **Online payments are not connected.** Paid courses stay closed until you integrate a payment provider. `PAYMENTS_SIMULATE=true` imitates payments for local demos only; never use it on a live site.
- The interface is in English. The layout supports right-to-left languages and an Arabic font is included, but there is no Arabic translation yet.

## Requirements

PHP 8.2+, Composer 2, Node.js 20+, and MySQL 8 or SQLite.

## Run it locally

```bash
git clone https://github.com/ahmadalbdour/ZenithaLMS.git
cd ZenithaLMS
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

To try it with SQLite, set these values in `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/ZenithaLMS/database/database.sqlite
CENTRAL_DB_DRIVER=sqlite
CENTRAL_DB_DATABASE=/absolute/path/to/ZenithaLMS/database/central.sqlite
```

Create the two empty files, then install and start the site:

```bash
touch database/database.sqlite database/central.sqlite
php artisan zenitha:install --demo
php artisan serve
```

The install command prepares the databases and asks for your administrator name, email and password. `--demo` adds sample courses and demo accounts with a public password, so **leave it out on a live site**.

For MySQL and production, see [INSTALLATION.md](INSTALLATION.md) and [docs/deployment.md](docs/deployment.md).

## Before you publish a site

| Setting in `.env` | Why |
| --- | --- |
| `APP_ENV=production`, `APP_DEBUG=false` | Hides technical error details from visitors |
| `APP_URL` | Used in links, emails and social previews |
| `MAIL_*` | Sends contact messages, confirmations and password resets |
| `CONTACT_EMAIL` | Receives messages from the contact form |
| `WHATSAPP_NUMBER` | Number with country code; the button is hidden while this is empty |

Also review the text of the privacy policy and the plans on the pricing page.

## Tests

```bash
php artisan test
```

## Documentation

[Installation](INSTALLATION.md) · [Database](DATABASE_SETUP.md) · [Deployment](docs/deployment.md) · [Organizations](docs/TENANCY.md) · [API](docs/API_DOCUMENTATION.md) · [Troubleshooting](docs/TROUBLESHOOTING.md) · [Security](SECURITY.md)

## License

[MIT](LICENSE)
