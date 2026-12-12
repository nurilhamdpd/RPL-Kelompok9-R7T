# Aplikasi Pengelolaan Penyewaan Peralatan Camping

Aplikasi web untuk mengelola penyewaan peralatan camping, dengan fitur **monitoring masa sewa** (countdown sisa waktu sampai batas pengembalian). Dipakai oleh **Admin** dan **Kasir**; pelanggan tidak memiliki akun.

## Fitur
- **Login/logout** dengan hak akses Admin dan Kasir
- **Dashboard**: ringkasan stok, transaksi aktif, countdown, status *Aktif / Mendekati Batas / Terlambat / Selesai*
- **Peralatan**: stok, harga, kondisi, gambar, deskripsi, dan spesifikasi (Admin)
- **Pelanggan**: tambah, cari, ubah (hapus oleh Admin)
- **Sewa baru**: durasi 1-7 hari, cek stok, total dan batas pengembalian otomatis (Kasir)
- **Pengembalian**: denda otomatis bila terlambat, stok diperbarui sesuai kondisi barang (Kasir)
- **Riwayat dan nota**: pencarian, filter status/tanggal, nota dapat dicetak
- **Harga & denda** dan **kelola akun** (Admin)
- Tampilan **responsif** (menu bawah dan kartu di ponsel)

## Teknologi
PHP 8 (PDO) · MySQL/MariaDB · Apache (XAMPP) · HTML, CSS, JavaScript

## Instalasi
1. Jalankan **Apache** dan **MySQL** di XAMPP.
2. Salin folder ini ke `C:\xampp\htdocs\rental-camping`.
3. Di phpMyAdmin, impor `database.sql`
   (jika database sudah ada sebelum fitur gambar, jalankan `migrasi_gambar.sql`).
4. Sesuaikan `config/database.php` bila user/kata sandi MySQL berbeda.
5. Buka `http://localhost/rental-camping/`

Akun awal (dibuat otomatis, **segera ganti**): `admin / admin123` dan `kasir / kasir123`.

## Struktur
```
index.php          router
config/            koneksi database (PDO)
includes/          functions, auth (sesi dan peran), header, footer
actions/           proses simpan (POST) per fitur
pages/             tampilan per halaman
assets/            css/style.css, js/ (countdown, form sewa)
uploads/           gambar peralatan
database.sql       skema dan data awal
```

## Basis data (`rental_camping`)
| Tabel | Isi |
|---|---|
| `pengguna` | akun Admin/Kasir (kata sandi ter-hash) |
| `peralatan` | barang, stok, harga sewa/hari, kondisi, gambar, spesifikasi |
| `pelanggan` | nama dan nomor kontak |
| `transaksi` | pelanggan, kasir, mulai, durasi, batas pengembalian, total, status |
| `detail_transaksi` | barang per transaksi, jumlah, `harga_digunakan`, subtotal |
| `pengembalian` | waktu aktual, kondisi barang, denda (satu per transaksi) |
| `pengaturan` | `tarif_denda_per_jam`, `ambang_mendekati_jam` |

Relasi: pelanggan 1-* transaksi · kasir 1-* transaksi · transaksi 1-1..* detail · peralatan 1-* detail · transaksi 1-0..1 pengembalian.

## Aturan bisnis utama
- Durasi sewa **1-7 hari**; jumlah tidak boleh melebihi stok.
- `total = jumlah x harga/hari x durasi`; `batas pengembalian = mulai + durasi`.
- Countdown dihitung dari batas yang **tersimpan di database** dan waktu server, sehingga tidak berubah saat halaman dimuat ulang.
- Denda hanya jika terlambat: `ceil(selisih jam) x tarif/jam` (bawaan Rp5.000/jam, ubah di menu *Harga & Denda*); tepat waktu = Rp0.
- Barang rusak tidak masuk kembali ke stok siap sewa.
- Harga tersimpan per transaksi, jadi perubahan harga tidak mengubah riwayat.

## Keamanan
Kata sandi `password_hash`, query PDO *prepared statement*, keluaran di-escape, kontrol akses per peran, unggah gambar divalidasi (JPG/PNG/WEBP, maks. 2 MB), penyimpanan transaksi memakai transaksi database agar stok tetap konsisten. Pada jaringan publik gunakan HTTPS dan user MySQL khusus.

## Dokumen terkait
Tautan Google Drive (kode, diagram, dokumen rancangan): `[tempel tautan di sini]`
