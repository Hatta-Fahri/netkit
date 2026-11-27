<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

---

# NetKit — Catatan Proyek

## Versi

| Komponen         | Versi         |
|------------------|---------------|
| PHP              | 8.4.10        |
| Composer         | 2.8.10        |
| Laravel Framework| 13.44.1       |
| Node.js          | 24.4.1        |
| Tailwind CSS     | 4.x           |
| Vite             | 8.x           |
| MySQL            | 9.3.0         |

## Status Setup

- Laravel di-install via `composer create-project laravel/laravel netkit`
- `php artisan serve` berhasil menampilkan halaman awal (HTTP 200)
- NPM dependencies sudah di-install
- Database default: SQLite (akan diubah ke MySQL di T0.2)
- MySQL database `netkit` dibuat, `.env` dikonfigurasi ke MySQL, migration sukses (users, cache, jobs)
- Alpine.js, htmx.org di-install via npm, di-import di `app.js`; Tailwind CSS aktif via Vite
- Halaman uji `/test` menampilkan komponen Alpine (counter) dan class Tailwind dengan benar
