# Warung Order System

Aplikasi pemesanan makanan berbasis web untuk warung, kafe, dan restoran yang dibangun dengan **Laravel 12**, **SQLite**, dan **Tailwind CSS v4**. Dirancang untuk alur kerja cepat dari meja pelanggan (via QR code), dapur, hingga kasir POS dalam satu antarmuka yang hangat, kontras, dan nyaman dipakai di ponsel maupun desktop.

## Fitur Utama

### Pengalaman Pelanggan (QR Ordering)
- **Halaman Sambutan & Info Warung**: menampilkan jam buka, alamat, nomor telepon (klik untuk telepon), serta kata sandi WiFi dengan tombol salin 1-klik.
- **Menu QR Mobile-First**: pencarian instan dengan tombol hapus cepat, filter kategori, dan **stepper jumlah langsung (`- qty +`)** di setiap kartu menu yang tersinkron otomatis dengan keranjang.
- **Keranjang & Catatan Dapur**: ringkasan rincian pesanan bergaya struk, input nama pemesan dan catatan khusus, serta kalkulasi pajak otomatis.
- **Pemilihan Pembayaran & Lacak Pesanan**: mendukung Tunai, QRIS, Transfer Bank, dan E-Wallet, lengkap dengan halaman pelacakan progres pesanan secara otomatis.

### Admin Panel & Operasional
- **Dashboard Berfokus Antrean**: menampilkan antrean pesanan aktif sebagai fokus utama dengan tombol pembaruan status cepat (*Konfirmasi*, *Mulai Masak*, *Siap Saji*, *Disajikan*, *Selesai*) beserta ringkasan pendapatan dan okupansi meja hari ini.
- **Manajemen Pesanan & Pembayaran**: filter berdasarkan status, metode pembayaran, tanggal, atau kata kunci; konfirmasi/tolak pembayaran dan cetak struk.
- **Manajemen Katalog & Meja**: kelola kategori, item menu (termasuk status ketersediaan dan menu unggulan), meja beserta generator & cetak QR code, laporan pesanan, dan pengaturan warung.

### POS Kasir Responsif
- **Siap Layar Sentuh & Desktop**: tampilan split-screen pada desktop dan drawer keranjang slide-over pada tablet/ponsel.
- **Perhitungan Cepat**: pilihan nominal cepat (*Uang Pas*, `+5rb`, `+10rb`, `+20rb`, `+50rb`), kalkulasi kembalian real-time, riwayat transaksi hari ini, dan cetak struk.
- **Pintasan Keyboard POS**:
  - `F2` : fokus ke kolom pencarian menu
  - `F9` : buka modal pembayaran
  - `F12` : buka riwayat transaksi hari ini
  - `Esc` : tutup modal atau drawer aktif

## Teknologi

- **Backend**: Laravel 12, PHP 8.2+
- **Database**: SQLite (tanpa perlu konfigurasi MySQL terpisah)
- **Frontend**: Blade, Tailwind CSS v4, Vite, Plus Jakarta Sans
- **Realtime (opsional)**: Laravel Echo / Reverb dengan fallback auto-refresh

## Cara Instalasi

### Opsi 1: Menggunakan Skrip Windows
```bash
git clone https://github.com/nedainst/Order-system.git
cd Order-system
./install.bat
./start.bat
```

### Opsi 2: Instalasi Manual
```bash
git clone https://github.com/nedainst/Order-system.git
cd Order-system

cp .env.example .env
composer install
npm install
npm run build

php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8080
```

Buka aplikasi di browser pada `http://localhost:8080`.

## Akses Halaman & Akun Default

| Halaman | URL |
|---|---|
| Halaman Depan Pelanggan | `http://localhost:8080/` |
| Menu Pemesanan Meja (contoh Meja 1) | `http://localhost:8080/menu/1` |
| Login Staf / Admin | `http://localhost:8080/login` |
| Dashboard Admin | `http://localhost:8080/admin` |
| POS Kasir | `http://localhost:8080/admin/pos` |

**Akun Admin Default (hasil seeder):**
- **Email**: `admin@warung.com`
- **Password**: `password`

> Disarankan untuk segera mengganti kata sandi default sebelum digunakan di lingkungan produksi.

## Lisensi

Proyek ini dirilis di bawah lisensi MIT.
