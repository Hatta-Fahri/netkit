# TASKS.md — Roadmap NetKit

Aturan: kerjakan berurutan, satu tugas per sesi. Centang `[x]` hanya jika kriteria selesai terpenuhi dan test lulus.

## Fase 0 — Setup
- [x] **T0.1 Instal Laravel**: `composer create-project laravel/laravel netkit`, catat versi di `CLAUDE.md`.
  - Selesai jika: `php artisan serve` menampilkan halaman awal.
- [ ] **T0.2 Konfigurasi MySQL**: buat database `netkit`, atur `.env`, jalankan `php artisan migrate`.
  - Selesai jika: migrate sukses tanpa error.
- [ ] **T0.3 Frontend dasar**: pasang Alpine.js dan htmx lewat npm, import di `app.js`; pastikan Tailwind aktif via Vite.
  - Selesai jika: komponen Alpine contoh dan class Tailwind tampil di halaman uji.
- [ ] **T0.4 Layout utama**: `layouts/app.blade.php` dengan navigasi (Kalkulator, Cheat Sheet, Generator, Troubleshooting, Lookup, Konsep, Catatan), mode gelap, responsif.
  - Selesai jika: navigasi berfungsi di desktop dan HP, toggle gelap bekerja dan tersimpan.
- [ ] **T0.5 Setup Vitest**: konfigurasi dan satu test contoh.
  - Selesai jika: `npx vitest run` lulus.

## Fase 1A — Kalkulator (JS murni)
- [ ] **T1.1 Modul `ipv4.js`**: parse, validasi, hitung network/broadcast/netmask/wildcard/range host/jumlah host.
  - Selesai jika: contoh `192.168.1.0/26` di SPEC lulus test, termasuk kasus /30, /31, /32, dan input invalid.
- [ ] **T1.2 Halaman subnetting**: form dengan hasil real-time (Alpine), tombol salin.
- [ ] **T1.3 Modul dan halaman `convert.js`**: biner/desimal/hex, CIDR ke netmask dan sebaliknya.
- [ ] **T1.4 Modul dan halaman `vlsm.js`**: input blok dan daftar kebutuhan host, urut terbesar dulu, deteksi blok tidak cukup.
  - Selesai jika: contoh VLSM di SPEC lulus.
- [ ] **T1.5 Modul dan halaman `supernet.js`**: ringkasan rute dari beberapa jaringan; beri peringatan jika tidak bisa dirangkum tepat.
- [ ] **T1.6 Modul dan halaman `bandwidth.js`**: waktu transfer, throughput, konversi Mbps/MB/s.

## Fase 1B — Cheat Sheet
- [ ] **T2.1 Migration, model, seeder `commands`** dengan data awal minimal 15 command per vendor (Cisco, MikroTik, Linux, Windows, Juniper).
- [ ] **T2.2 Halaman cheat sheet**: filter vendor/kategori, pencarian cepat, tombol salin, penjelasan parameter.
  - Selesai jika: mencari "vlan" menampilkan command terkait lintas vendor.
- [ ] **T2.3 Feature test** untuk halaman dan pencarian.

## Fase 1C — Generator Config
- [ ] **T3.1 Generator Cisco**: VLAN, trunk, DHCP, NAT, ACL.
- [ ] **T3.2 Generator MikroTik**: VLAN, DHCP server, NAT, firewall dasar.
- [ ] **T3.3 Generator OSPF dan eBGP** (Cisco dulu).
  - Semua selesai jika: output sesuai contoh di SPEC, ada test untuk tiap template, dan validasi input (VLAN 1–4094, IP valid).

## Fase 1D — Referensi dan Panduan
- [ ] **T4.1 Lookup port/protokol**: data statis JSON, pencarian berdasarkan nomor atau nama.
- [ ] **T4.2 Lookup OUI MAC vendor**: data OUI (ukuran dipertimbangkan), validasi format MAC.
- [ ] **T4.3 Troubleshooting berbasis alur**: minimal 3 alur ("tidak bisa ping", "tidak dapat IP DHCP", "internet lambat").
- [ ] **T4.4 Halaman konsep**: OSI, TCP/IP, routing protocol dengan diagram (SVG).

## Fase 1E — Catatan dan Dokumentasi
- [ ] **T5.1 IPAM sederhana**: CRUD `ip_plans` dan `ip_assignments`, deteksi IP duplikat.
- [ ] **T5.2 Inventaris perangkat**: CRUD `devices`.
- [ ] **T5.3 Snippet config favorit**: CRUD `snippets` dengan tag dan pencarian.
- [ ] **T5.4 Feature test** untuk ketiga modul.

## Fase 1F — Penutup
- [ ] **T6.1 Review**: jalankan semua test, Pint, cek tampilan mobile dan mode gelap.
- [ ] **T6.2 `npm run build`** dan pastikan berjalan tanpa dev server.
- [ ] **T6.3 README.md**: cara instalasi dan penggunaan.

## Fase 2 (ditunda)
- [ ] Subnetting IPv6, kompresi/ekspansi
- [ ] Autentikasi dan multi-pengguna
- [ ] Diagnosa: DNS lookup, whois, cek port, traceroute (dengan rate limit dan validasi target)
- [ ] Template dokumentasi jaringan
- [ ] Kuis subnetting dan flashcard command
- [ ] Diagram topologi, diff config, import/export
