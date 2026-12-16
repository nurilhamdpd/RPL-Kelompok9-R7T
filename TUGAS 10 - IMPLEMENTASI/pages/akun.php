<?php
// pages/akun.php
// Kelola akun pengguna (Admin)

// Ambil data akun jika sedang dalam mode edit
$ed = isset($_GET['edit'])
    ? q("SELECT * FROM pengguna WHERE id=?", [$_GET['edit']])->fetch()
    : null;
?>

<!-- Form Tambah dan Ubah Akun -->
<div class="card">

    <h3>
        <?= $ed ? 'Ubah' : 'Tambah' ?> akun pengguna
    </h3>

    <form method="post">

        <input
            type="hidden"
            name="id"
            value="<?= $ed['id'] ?? '' ?>"
        >

        <div class="row">

            <!-- Nama Pengguna -->
            <div>
                <label>Nama</label>

                <input
                    name="nama"
                    required
                    value="<?= e($ed['nama'] ?? '') ?>"
                >
            </div>

            <!-- Username -->
            <div>
                <label>Username</label>

                <input
                    name="username"
                    required
                    value="<?= e($ed['username'] ?? '') ?>"
                >
            </div>

        </div>

        <div class="row">

            <!-- Password -->
            <div>
                <label>
                    Kata sandi
                    <?= $ed
                        ? '(kosongkan jika tidak diubah)'
                        : '(min. 6 karakter)' ?>
                </label>

                <input
                    name="password"
                    type="password"
                    autocomplete="new-password"
                >
            </div>

            <!-- Peran Pengguna -->
            <div>
                <label>Peran</label>

                <select name="role">

                    <?php foreach (['kasir', 'admin'] as $r): ?>

                        <option
                            value="<?= e($r) ?>"
                            <?= ($ed['role'] ?? 'kasir') == $r
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($r) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

        </div>

        <button>Simpan</button>

    </form>

</div>


<!-- Daftar Akun Pengguna -->
<div class="card">

    <div class="w">

        <table>

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $akun = q(
                    "SELECT * FROM pengguna ORDER BY role,nama"
                )->fetchAll();
                ?>

                <?php foreach ($akun as $r): ?>

                    <tr>

                        <!-- Nama -->
                        <td>
                            <?= e($r['nama']) ?>
                        </td>

                        <!-- Username -->
                        <td>
                            <?= e($r['username']) ?>
                        </td>

                        <!-- Peran -->
                        <td>
                            <?= e($r['role']) ?>
                        </td>

                        <!-- Status -->
                        <td>
                            <?= e($r['status']) ?>
                        </td>

                        <!-- Aksi -->
                        <td>

                            <a
                                class="btn"
                                href="?p=akun&edit=<?= e($r['id']) ?>"
                            >
                                Ubah
                            </a>

                            <form
                                method="post"
                                style="display: inline;"
                                onsubmit="return confirm('Ubah status akun ini?')"
                            >

                                <button
                                    class="red"
                                    name="toggle"
                                    value="<?= e($r['id']) ?>"
                                >
                                    <?= $r['status'] == 'aktif'
                                        ? 'Nonaktifkan'
                                        : 'Aktifkan' ?>
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>
