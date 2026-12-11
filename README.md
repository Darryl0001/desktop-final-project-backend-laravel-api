# SiteGuard Backend

Standalone Laravel 12 API backed by PostgreSQL.

## Prerequisites

- PHP 8.2 or newer with `pdo_pgsql` enabled
- Composer
- A running PostgreSQL server

On Windows, run `php --ini` to find the active `php.ini`, then enable `extension=pdo_pgsql` in that file.

## Local setup

### 1. Create the database

For a fresh setup, run these commands in `psql` as a PostgreSQL administrator. The `\password` command prompts for the new login's password.

```sql
CREATE ROLE siteguard LOGIN;
\password siteguard
CREATE DATABASE siteguard OWNER siteguard;
```

### 2. Configure Laravel

From the `SiteGuard.Backend` folder, run `composer install`. If you need a new `.env`, create it in PowerShell.

```powershell
Copy-Item .env.example .env
```

Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match PostgreSQL. Run `php artisan key:generate` once for a new `.env`.

### 3. Migrate and start

```powershell
php artisan migrate
php artisan serve --host=127.0.0.1
```

In a second PowerShell window, verify the API and database connection.

```powershell
Invoke-RestMethod http://127.0.0.1:8000/api/v1/settings
```

### 4. Run the desktop app

Keep Laravel running. From the `final_project` folder, start the desktop app.

```powershell
dotnet run --project .\SiteGuard\SiteGuard.Desktop\SiteGuard.Desktop.csproj
```

The desktop app uses `http://127.0.0.1:8000/api/v1/` by default. Set `SITEGUARD_API_URL` in PowerShell before launching if Laravel is listening at a different address. Include `/api/v1/` in that URL.
