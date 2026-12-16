<?php
// config/database.php - Koneksi database (PDO) dan zona waktu
date_default_timezone_set('Asia/Jakarta');
$db = new PDO('mysql:host=localhost;dbname=budalcamp;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => 2, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
