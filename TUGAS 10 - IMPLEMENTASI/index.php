<?php
// index.php - Router utama: memuat konfigurasi, menjalankan aksi (POST), lalu menampilkan halaman
session_start();
require 'config/database.php';
require 'includes/functions.php';
require 'includes/auth.php';
foreach (['peralatan', 'pelanggan', 'akun', 'pengaturan', 'transaksi', 'kembali'] as $a) require "actions/$a.php";

$halaman = ['login', 'dashboard', 'peralatan', 'pelanggan', 'transaksi', 'kembali', 'riwayat', 'akun', 'pengaturan', 'nota'];
if (!in_array($p, $halaman)) $p = 'dashboard';
require 'includes/header.php';
require "pages/$p.php";
require 'includes/footer.php';
