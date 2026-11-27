# CLAUDE.md — Aturan untuk Agent (NetKit)

Baca `SPEC.md`, `ARCHITECTURE.md`, dan `TASKS.md` sebelum mengerjakan apa pun.

## Proyek
NetKit: toolkit networking berbasis web. Laravel + Blade + Alpine.js + htmx + Tailwind (Vite) + MySQL. Bahasa UI: Indonesia.

## Cara Menjalankan
```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
# buat database `netkit` di MySQL, atur DB_* di .env
php artisan migrate --seed
composer run dev          # atau: php artisan serve + npm run dev
```

## Cara Menguji
```bash
php artisan test          # backend
npx vitest run            # logika JS (kalkulator, generator)
```
Semua test harus lulus sebelum sebuah tugas dicentang selesai.

## Aturan Kerja
1. Kerjakan **satu tugas per sesi** dari `TASKS.md`. Setelah selesai dan test lulus, centang tugasnya, lalu berhenti dan laporkan.
2. **Jangan ubah file di luar modul tugas yang sedang dikerjakan**, kecuali file bersama yang memang perlu (route, layout) dan sebutkan perubahannya.
3. Setelah `php artisan --version` pertama kali dijalankan, catat versi Laravel di bagian "Versi" di bawah dan pakai sintaks sesuai versi itu.
4. Jangan menambah dependency baru tanpa alasan jelas; sebutkan alasannya di laporan.
5. Jangan mengerjakan fitur di luar "Versi 1" di `SPEC.md`.

## Konvensi Kode
**JavaScript (`resources/js/lib/`)**
- Modul ES, fungsi murni, tanpa akses DOM. Input tidak valid melempar `Error` dengan pesan bahasa Indonesia, atau mengembalikan objek `{ ok: false, error }` (pilih satu gaya dan konsisten).
- Alamat IPv4 dihitung dengan bilangan bulat 32-bit tidak bertanda (`>>> 0`), bukan manipulasi string.
- Setiap fungsi publik punya test Vitest di `tests/js/`.

**PHP/Laravel**
- Controller tipis; validasi lewat Form Request; query lewat Eloquent.
- Nama tabel jamak snake_case, model tunggal PascalCase, migration terpisah per tabel.
- Ikuti PSR-12; jalankan `./vendor/bin/pint` sebelum selesai.

**Blade/Alpine/Tailwind**
- Layout tunggal `layouts/app.blade.php`; tiap halaman memakai `@extends` atau komponen.
- Komponen Alpine kecil dan didaftarkan di `app.js`; hindari JS inline panjang di Blade.
- Dukung mode gelap (`dark:` class) dan tampilan mobile dari awal.
- Teks UI dalam bahasa Indonesia; tombol salin harus memberi umpan balik ("Tersalin").

## Keamanan
- Fase 1 tanpa login: jangan bind ke jaringan publik.
- Jangan pernah menjalankan perintah shell dari input pengguna tanpa validasi ketat (fase 2: diagnosa).
- Jangan commit `.env` atau data rahasia.

## Versi
- PHP: 8.4.10
- Composer: 2.8.10
- Node: 24.4.1
- MySQL: 9.3.0
- Laravel: _(isi setelah instalasi)_
