# Finance Manager

[![CI](https://github.com/CarlosSantanaM/finance-manager/actions/workflows/ci.yml/badge.svg)](https://github.com/CarlosSantanaM/finance-manager/actions/workflows/ci.yml)

A personal finance app built with Laravel. You register your accounts, categorise income and expenses, and the dashboard shows the balance, the month's totals and where the money went.

I built it to practice structuring a Laravel application beyond the basics: ownership rules enforced in more than one layer, a tested domain, and a pipeline that fails when style, types or tests slip.

## Features

- Accounts with a live balance (initial balance + income − expenses)
- Income and expense categories, unique per user and type
- Transactions with pagination and filters by period, type, account and category
- CSV export that respects the active filters
- Dashboard with monthly totals, a six-month chart and expenses by category
- English and Portuguese interface, switchable from the header (also formats money and dates accordingly)
- Demo mode: the app opens straight into a seeded account, with no sign-up or login
- Registration, login, password reset and profile management (when demo mode is off)
- Every user only ever sees their own data

## Stack

- PHP 8.4, Laravel 12
- Blade, Alpine.js, Tailwind CSS 3, Chart.js, Vite
- SQLite by default (any database supported by Laravel works)
- Pest for tests, Laravel Pint for style, Larastan for static analysis
- GitHub Actions for CI

## Data model

```mermaid
erDiagram
    USER ||--o{ ACCOUNT : owns
    USER ||--o{ CATEGORY : owns
    USER ||--o{ TRANSACTION : owns
    ACCOUNT ||--o{ TRANSACTION : holds
    CATEGORY ||--o{ TRANSACTION : classifies

    ACCOUNT {
        string name
        decimal initial_balance
    }
    CATEGORY {
        string name
        enum type "income | expense"
    }
    TRANSACTION {
        enum type "income | expense"
        decimal amount
        date date
        string description
        datetime deleted_at
    }
```

## Getting started

Requirements: PHP 8.2+, Composer, Node 20.19+.

```bash
git clone https://github.com/CarlosSantanaM/finance-manager.git
cd finance-manager

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

npm install
npm run build
php artisan serve
```

There is no login step. `.env.example` ships with `APP_DEMO=true`, which signs you in automatically as the seeded demo user, with six months of sample data. Set `APP_DEMO=false` to get the regular registration and login screens (`demo@example.com` / `password` still works).

The sample data is created in the language set by `APP_LOCALE`. To seed it in Portuguese:

```bash
APP_LOCALE=pt_BR php artisan migrate:fresh --seed
```

The interface language can be switched at any time from the header. For development with hot reload, run `composer run dev`.

## Quality checks

```bash
composer test      # Pest
composer lint      # Pint (check only)
composer analyse   # Larastan
```

The same three steps run on every push and pull request.

## Design decisions

- **Ownership is enforced twice.** Policies block access to records that belong to someone else, and the form requests validate that the account and category sent with a transaction belong to the authenticated user. A forged id fails validation instead of reaching the database.
- **The category decides the transaction type.** A transaction's type must match its category's type, so an expense can never be filed under an income category.
- **Money is stored as `decimal(12, 2)`**, never as a float, and balances are computed in the database with `withSum` so listing accounts stays at a fixed number of queries.
- **Transactions use soft deletes.** Deleted entries drop out of balances and reports but are not lost. Categories with transactions cannot be deleted.
- **Demo mode is a flag, not a fork.** A small middleware signs the demo user in when `APP_DEMO` is on, so reviewers can run the project without creating an account. Everything underneath (policies, per-user scoping) is the same code path as a normal login, and the profile routes are disabled while the flag is on.
- **Translations are plain Laravel.** UI strings go through `__()` with a `pt_BR.json` file, validation messages and field names have their own Portuguese file, and a test fails if a string used by the app has no translation.
- **Report queries live in a service.** `DashboardSummary` holds the aggregation logic, which keeps the controller thin and lets the numbers be tested without HTTP.

## Project layout

```
app/
  Enums/              TransactionType
  Http/Controllers/   Accounts, categories, transactions, dashboard
  Http/Requests/      Validation, including ownership rules
  Models/             Eloquent models with typed relations and scopes
  Policies/           One policy per owned model
  Services/           DashboardSummary
tests/Feature/        CRUD flows, policies, filters, export, dashboard, models
```

## License

[MIT](LICENSE)
