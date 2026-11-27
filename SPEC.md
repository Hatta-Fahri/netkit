# SPEC.md — NetKit (Toolkit Networking)

## 1. Tujuan
Website toolkit untuk membantu pekerjaan dan belajar networking: kalkulator, cheat sheet command, generator konfigurasi, alat diagnosa, dan catatan/dokumentasi jaringan.

## 2. Pengguna
- Pengguna utama: pemilik proyek (pemakaian pribadi), belajar dan bekerja dengan Cisco, MikroTik, Linux.
- Pengguna sekunder (nanti): teman/tim.

## 3. Bahasa UI
Bahasa Indonesia. Istilah teknis tetap dalam bahasa Inggris (subnet mask, broadcast, VLAN, dst.).

## 4. Ruang Lingkup

### Versi 1 (fase 1, tanpa login)
| Modul | Fitur |
|---|---|
| Kalkulator | Subnetting IPv4, VLSM, konversi biner/desimal/hex, CIDR ke netmask, supernetting, kalkulator bandwidth |
| Cheat sheet | Command Cisco IOS, MikroTik, Juniper, Linux, Windows; dikelompokkan per tugas; pencarian cepat; tombol salin; penjelasan parameter |
| Generator config | VLAN, trunk, DHCP, NAT, ACL, OSPF, eBGP; generator script MikroTik; form lalu hasil siap tempel |
| Panduan troubleshooting | Alur keputusan berbasis layer (contoh: "tidak bisa ping") |
| Lookup | Port dan protokol; MAC vendor (OUI) |
| Konsep | Penjelasan OSI, TCP/IP, routing protocol dengan diagram |
| Catatan | IPAM sederhana, inventaris perangkat, snippet config favorit (disimpan di MySQL, tanpa login) |

### Versi 2 (ditunda)
- Subnetting IPv6 dan kompresi/ekspansi alamat
- DNS lookup, whois, cek port terbuka, traceroute (butuh backend dan pembatasan keamanan)
- Login dan multi-pengguna
- Template dokumentasi jaringan
- Kuis subnetting, flashcard command
- Diagram topologi drag and drop, diff config, import/export

## 5. Contoh Input dan Output

### Subnetting IPv4
Input: `192.168.1.0/26`
Output:
- Network: 192.168.1.0
- Broadcast: 192.168.1.63
- Netmask: 255.255.255.192
- Wildcard: 0.0.0.63
- Host pertama: 192.168.1.1
- Host terakhir: 192.168.1.62
- Jumlah host usable: 62

### VLSM
Input: blok `10.0.0.0/24`, kebutuhan host: 100, 50, 20, 2
Output (urut dari kebutuhan terbesar):
- 100 host: 10.0.0.0/25 (126 usable)
- 50 host: 10.0.0.128/26 (62 usable)
- 20 host: 10.0.0.192/27 (30 usable)
- 2 host: 10.0.0.224/30 (2 usable)

### Konversi
Input: `192.168.1.1`
Output biner: `11000000.10101000.00000001.00000001`, hex: `C0.A8.01.01`

### CIDR ke netmask
Input: `/20` → Output: `255.255.240.0`

### Supernetting
Input: `192.168.0.0/24`, `192.168.1.0/24`, `192.168.2.0/24`, `192.168.3.0/24`
Output: `192.168.0.0/22`

### Bandwidth
Input: file 2 GB, kecepatan 50 Mbps
Output: sekitar 5 menit 28 detik (belum termasuk overhead). Konversi: 50 Mbps = 6,25 MB/s.

### Generator config (contoh VLAN Cisco)
Input: VLAN ID 10, nama `STAFF`, interface `Gi0/1-10` mode access
Output:
```
vlan 10
 name STAFF
interface range Gi0/1-10
 switchport mode access
 switchport access vlan 10
```

## 6. Kriteria Keberhasilan
- Semua kalkulator menghasilkan jawaban benar untuk kasus uji di TESTING (nanti) dan dihitung di browser secara instan.
- Validasi input jelas (IP tidak valid, CIDR di luar rentang) dengan pesan error bahasa Indonesia.
- Bisa dipakai di HP dan laptop; mode gelap tersedia.
- Halaman kalkulator tetap berfungsi tanpa internet.

## 7. Di Luar Lingkup Versi 1
Autentikasi, pemindaian jaringan dari server, integrasi perangkat nyata (SSH/API), aplikasi mobile native.
