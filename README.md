<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# TrackSubs

A personal subscription tracker built with **Laravel 13**, **Breeze**, **Tailwind CSS v4**, and **Alpine.js**. Track your subscriptions across vendors, keep an eye on renewals, get reminded before payments are due, and see your spending at a glance — all in your preferred currency.

URL : https://tracksubs.quem-studio.com

## Features

- 🔐 **Authentication** — Breeze-powered login, registration, email verification, and password reset.
- 📦 **Subscriptions** — Full CRUD for subscriptions with name, description, amount, currency (USD / IDR), billing period (monthly / yearly / one-time), start/end dates, and automatic next-billing-date calculation.
- 🏢 **Vendors** — Manage the services you subscribe to, each owned by a user with its own website and description.
- ⏰ **Reminders** — Create per-subscription reminders (`days_before`), view a reminders center with status tabs (pending / due / sent / missed), and get daily email notifications before renewals.
- 📊 **Executive dashboard** — KPI cards (monthly/annual spend), billing-period donut chart, vendor spend bars, upcoming renewals, and recent subscriptions.
- 💱 **Currency conversion** — Session-persisted USD/IDR display toggle, with rates auto-refreshed via the ExchangeRate-API (v6) and locale-aware formatting (`$1,234.56` / `Rp 1.234.567`).
- ⚙️ **Scheduled reminders** — Laravel scheduler sends reminder emails daily at 09:00 via the `subscriptions:send-reminders` command (no cron needed locally — runs with `schedule:work`).
- 🎨 **Custom design system** — Indigo/violet/fuchsia `@theme` palette, reusable `.card` / `.btn-*` / `.input` / `.badge-*` component classes, responsive sidebar layout, and dependency-free SVG charts.

## Tech Stack

| Layer        | Technology                                   |
| ------------ | -------------------------------------------- |
| Framework    | Laravel 13 (PHP ^8.3)                        |
| Frontend     | Blade + Tailwind CSS v4 + Alpine.js (Vite)   |
| Auth         | Laravel Breeze                               |
| Database     | SQLite (default), Eloquent ORM               |
| Queue        | Database driver (`QUEUE_CONNECTION=database`)|
| Mail         | Log driver by default (`MAIL_MAILER=log`)    |
| Dev tooling  | Laravel Pint, Pail, Tinker, Boost            |

## Requirements

- **PHP** ≥ 8.3 (with SQLite, GD, and other common extensions)
- **Composer** ≥ 2
- **Node.js** ≥ 20 and **npm** (for Vite / Tailwind)
- Optionally [Laravel Herd](https://herd.laravel.com/) (or `php artisan serve`) to run the app locally

## Quick Start

The fastest way to get up and running — this runs the full install, configures `.env`, generates an app key, migrates the database, and builds the frontend:

```bash
composer run setup
```

This is equivalent to:

```bash
composer install
cp .env.example .env          # or copy manually
php artisan key:generate
php artisan migrate
npm install
npm run build
```

Then start the app:

```bash
composer run dev
```

This launches everything concurrently: the web server, the queue worker, Laravel Pail (log tail), and the Vite dev server.

Visit **http://127.0.0.1:8000** and register an account — or use the seeded demo account below.

### Manual Setup

Prefer to do it step by step? Follow the steps in the table above individually:

```bash
# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Environment configuration
cp .env.example .env
php artisan key:generate

# 3. Database (SQLite file is created automatically; otherwise set DB_* in .env)
php artisan migrate

# 4. Seed demo data (optional but recommended)
php artisan db:seed

# 5. Build assets
npm run build          # production build
# or, for development with hot reload:
npm run dev

# 6. Serve the app
php artisan serve      # http://127.0.0.1:8000
```

> **Tip:** if you use Laravel Herd, the site is served automatically at `http://tracksubs.test`.

## Demo Data & Test Login

Running `php artisan db:seed` creates:

- A **test user**: `test@example.com` (password is `password` by default — check `database/seeders/DatabaseSeeder.php`)
- Seeded **currency rates** (USD↔IDR)
- A starter set of **vendors**

## Configuration

Copy `.env.example` to `.env` and review these variables:

| Variable                | Default            | Purpose                                             |
| ----------------------- | ------------------ | --------------------------------------------------- |
| `APP_NAME`              | `Laravel`          | App name shown in the UI and emails                 |
| `APP_URL`               | `http://localhost` | Base URL used for links and assets                  |
| `DB_CONNECTION`         | `sqlite`           | Database driver (SQLite out of the box)             |
| `QUEUE_CONNECTION`      | `database`         | Queue driver used by the reminder mailer            |
| `MAIL_MAILER`           | `log`              | `log` writes emails to `storage/logs/laravel.log`; switch to `smtp` for real sends |
| `EXCHANGERATE_API_KEY`  | *(empty)*          | Free key from [exchangerate-api.com](https://www.exchangerate-api.com/) to auto-refresh currency rates |

> 💡 **Email:** with `MAIL_MAILER=log`, reminder emails are written to `storage/logs/laravel.log` instead of being sent — perfect for local development. Configure `MAIL_*` with a real SMTP provider for production.

> 💱 **Currency:** without an `EXCHANGERATE_API_KEY`, the app falls back to the seeded/stored rates, so all features keep working offline.

## Scheduled Reminders

The daily reminder command is registered in `bootstrap/app.php`:

- **Locally (no cron):** run `php artisan schedule:work` — a long-running process that ticks every minute. It's already included in `composer run dev`.
- **Production:** add the standard cron entry:

  ```cron
  * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
  ```

Verify the schedule with:

```bash
php artisan schedule:list
```

Sends are logged (mail log) and the reminders center shows the last scheduler run/sent timestamps.

## Useful Artisan Commands

```bash
php artisan route:list          # list all routes
php artisan schedule:list       # show scheduled tasks
php artisan queue:listen        # process queued jobs (e.g. mails)
php artisan tinker              # interactive REPL
php artisan db:seed             # seed demo data
php artisan pail                # tail the application logs
vendor/bin/pint                 # format code (Laravel Pint)
npm run build                   # build frontend assets
npm run dev                     # Vite dev server with hot reload
```

## Testing

```bash
php artisan test
```

The test suite covers the core features. Factories are available for `User`, `Subscription`, `Vendor`, and reminders.

## Project Structure

```
app/
├── Http/Controllers/    # Web controllers (dashboard, subscriptions, vendors, reminders)
├── Models/              # Eloquent models (User, Subscription, Vendor, SubscriptionReminder, CurrencyRate)
├── Notifications/       # Mail notifications (reminder emails)
└── Services/            # CurrencyConverter (convert + locale-aware format)
bootstrap/app.php        # App config, routing, middleware, scheduler
database/
├── factories/           # Model factories
├── migrations/          # Schema migrations
└── seeders/             # Demo data (user, currency rates, vendors)
resources/
├── css/app.css          # Tailwind v4 @theme + component classes (design system)
├── js/app.js            # Alpine.js bootstrap
└── views/               # Blade templates (layouts, dashboard, CRUD pages)
routes/web.php           # Web routes
```

## License

TrackSubs is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
