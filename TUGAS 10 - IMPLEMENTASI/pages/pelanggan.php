<?php
// pages/pelanggan.php
// Pengelolaan data pelanggan

// Mengambil kata kunci pencarian
$k = $_GET['k'] ?? '';

// Mengambil data pelanggan jika dalam mode edit
$ed = isset($_GET['edit'])
    ? q(
        "SELECT * FROM pelanggan WHERE id = ?",
        [$_GET['edit']]
    )->fetch()
    : null;

// Mengambil data pelanggan berdasarkan pencarian
$pelanggan = q(
    "SELECT * FROM pelanggan
     WHERE nama LIKE ? OR no_kontak LIKE ?
     ORDER BY nama",
    ["%$k%", "%$k%"]
)->fetchAll();
?>

<!-- Form Tambah dan Ubah Pelanggan -->
<div class="card">

    <h3>
        <?= $ed ? 'Ubah' : 'Tambah' ?> pelanggan
    </h3>

    <form method="post">

        <input
            type="hidden"
            name="id"
            value="<?= $ed['id'] ?? '' ?>"
        >

        <div class="row">

            <!-- Nama Pelanggan -->
            <div>

                <input
                    name="nama"
                    placeholder="Nama"
                    required
                    value="<?= e($ed['nama'] ?? '') ?>"
                >

            </div>

            <!-- Nomor Kontak -->
            <div>

                <input
                    name="kontak"
                    placeholder="Nomor kontak"
                    required
                    value="<?= e($ed['no_kontak'] ?? '') ?>"
                >

            </div>

        </div>

        <!-- Tombol Simpan -->
        <button>
            Simpan
        </button>

    </form>

</div>


<!-- Daftar dan Pencarian Pelanggan -->
<div class="card">

    <!-- Form Pencarian -->
    <form>

        <input
            type="hidden"
            name="p"
            value="pelanggan"
        >

        <input
            name="k"
            placeholder="Cari nama / kontak"
            value="<?= e($k) ?>"
        >

    </form>


    <!-- Tabel Data Pelanggan -->
    <div class="w">

        <table>

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($pelanggan as $r): ?>

                    <tr>

                        <!-- Nama Pelanggan -->
                        <td>
                            <?= e($r['nama']) ?>
                        </td>

                        <!-- Nomor Kontak -->
                        <td>
                            <?= e($r['no_kontak']) ?>
                        </td>

                        <!-- Tombol Aksi -->
                        <td>

                            <a
                                class="btn"
                                href="?p=pelanggan&edit=<?= e($r['id']) ?>"
                            >
                                Ubah
                            </a>

                            <!-- Tombol Hapus Khusus Admin -->
                            <?php if ($admin): ?>

                                <form
                                    method="post"
                                    style="display: inline;"
                                    onsubmit="return confirm('Hapus pelanggan ini?')"
                                >

                                    <button
                                        class="red"
                                        name="hapus"
                                        value="<?= e($r['id']) ?>"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <!-- Jika Data Tidak Ditemukan -->
                <?php if (!$pelanggan): ?>

                    <tr>
                        <td colspan="3">
                            Data pelanggan tidak ditemukan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
