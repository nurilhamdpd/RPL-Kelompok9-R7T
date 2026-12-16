<?php
// pages/login.php
// Halaman login pengguna
?>

<!-- Login Card -->
<div class="card login">

    <!-- Logo -->
    <div class="logo">
        ⛺
    </div>

    <!-- Judul Login -->
    <h2>
        Rental Budal Camp
    </h2>

    <p class="muted">
        Masuk untuk mengelola penyewaan
    </p>

    <!-- Form Login -->
    <form method="post">

        <!-- Username -->
        <label>
            Username
        </label>

        <input
            name="username"
            required
            autofocus
            autocomplete="username"
        >

        <!-- Password -->
        <label>
            Kata sandi
        </label>

        <input
            name="password"
            type="password"
            required
            autocomplete="current-password"
        >

        <!-- Tombol Login -->
        <button>
            Masuk
        </button>

    </form>

    <!-- Informasi Akun Demo -->
    <small class="muted">
        admin / admin123, kasir / kasir123
    </small>

</div>
