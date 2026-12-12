# Rental Peralatan Camping (PHP + MySQL + XAMPP)

1. Salin folder ke `htdocs`, jalankan Apache dan MySQL.
2. Import `database.sql` lewat phpMyAdmin.
3. Buka `http://localhost/rental-camping/` (admin / admin123, kasir / kasir123).

## Struktur
- `index.php` - router
- `config/database.php` - koneksi database
- `includes/` - functions, auth (sesi dan hak akses), header, footer
- `actions/` - proses POST per fitur (simpan, ubah, hapus)
- `pages/` - tampilan per halaman
- `assets/css/style.css`, `assets/js/` - gaya dan JavaScript (countdown, konfirmasi transaksi)
- `database.sql` - skema dan data awal
