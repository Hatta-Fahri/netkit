# ARCHITECTURE.md — NetKit

## 1. Stack
| Lapisan | Pilihan |
|---|---|
| Bahasa backend | PHP 8.4 |
| Framework | Laravel (versi stabil terbaru dari `composer create-project`) |
| Database | MySQL 9.x |
| Template | Blade |
| Interaksi UI | Alpine.js |
| Request server dari UI | htmx (fase 2 dan fitur yang butuh server) |
| CSS | Tailwind CSS via Vite |
| Bundler | Vite (bawaan Laravel) |
| Test backend | Pest atau PHPUnit |
| Test logika JS | Vitest |

## 2. Lingkungan Pengembangan
- macOS (Homebrew): PHP 8.4.10, Composer 2.8.10, Node 24.4.1, MySQL 9.3.0
- Jalankan: `composer run dev` (jika tersedia) atau dua terminal: `php artisan serve` dan `npm run dev`

## 3. Prinsip Arsitektur
1. **Kalkulator dan generator config dihitung di browser** (JS murni). Tidak ada request server, hasil instan, bisa offline.
2. **Server hanya untuk yang butuh server**: penyimpanan (cheat sheet, catatan, IPAM) dan diagnosa jaringan (fase 2).
3. **Logika dipisah dari tampilan**: fungsi hitung berada di modul JS murni tanpa akses DOM, supaya mudah dites dengan Vitest.
4. **Data cheat sheet berbasis data, bukan hardcode**: menambah command cukup menambah baris data (seeder atau JSON), tanpa mengubah kode.

## 4. Struktur Folder
```
netkit/
├── app/
│   ├── Http/Controllers/
│   │   ├── CheatsheetController.php
│   │   ├── NoteController.php        # IPAM, inventaris, snippet
│   │   └── DiagnosticController.php  # fase 2
│   └── Models/
│       ├── Command.php
│       ├── IpPlan.php
│       ├── Device.php
│       └── Snippet.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── CommandSeeder.php
├── resources/
│   ├── css/app.css
│   ├── js/
│   │   ├── app.js                    # import Alpine, htmx, daftarkan komponen
│   │   └── lib/
│   │       ├── ipv4.js               # parse, validasi, subnet, wildcard
│   │       ├── vlsm.js
│   │       ├── convert.js            # biner/desimal/hex, CIDR <-> netmask
│   │       ├── supernet.js
│   │       ├── bandwidth.js
│   │       └── configgen/            # generator per vendor
│   │           ├── cisco.js
│   │           └── mikrotik.js
│   └── views/
│       ├── layouts/app.blade.php
│       ├── calculators/
│       ├── cheatsheet/
│       ├── generator/
│       ├── troubleshooting/
│       ├── lookup/
│       ├── concepts/
│       └── notes/
├── routes/web.php
└── tests/
    ├── Feature/
    └── js/                           # Vitest
```

## 5. Pembagian Modul
| Modul | Berjalan di | Database |
|---|---|---|
| Kalkulator dan konversi | Browser (JS) | Tidak |
| Generator config | Browser (JS) | Tidak |
| Cheat sheet command | Laravel + Blade (+ Alpine untuk filter/salin) | Ya (`commands`) |
| Lookup port/OUI | Laravel + Blade, atau data JSON statis | Opsional |
| Panduan troubleshooting | Blade + Alpine (alur keputusan) | Tidak |
| Konsep OSI/TCP-IP | Blade statis | Tidak |
| Catatan, IPAM, inventaris, snippet | Laravel | Ya |
| Diagnosa (DNS, whois, port, traceroute) | Laravel + htmx (fase 2) | Tidak |

## 6. Skema Database (awal)
- `commands`: id, vendor, category, command, description, parameters (JSON), tags
- `ip_plans`: id, network (CIDR), purpose, location, notes
- `ip_assignments`: id, ip_plan_id, ip_address, assigned_to, description
- `devices`: id, name, type, vendor, model, mgmt_ip, location, notes
- `snippets`: id, title, vendor, body, tags

## 7. Keamanan
- Fase 1 tanpa login, jadi hanya jalankan lokal atau di belakang jaringan tertutup. Jangan dipublikasikan ke internet sebelum ada autentikasi.
- Fitur diagnosa fase 2 (port scan, traceroute) wajib dibatasi: login, rate limit, validasi target, dan blokir rentang IP privat/internal untuk mencegah SSRF dan penyalahgunaan.
- Semua input pengguna divalidasi di server (Form Request) dan di klien.
- Jangan menyimpan password perangkat atau secret di snippet/inventaris tanpa enkripsi.

## 8. Catatan Teknis
- MySQL 9 menghapus plugin `mysql_native_password`; driver bawaan Laravel kompatibel dengan `caching_sha2_password`.
- Alpine.js dan htmx di-import lewat npm (bukan CDN) agar bisa offline.
