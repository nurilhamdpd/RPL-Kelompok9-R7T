
<?php
// pages/kembali.php
// Proses pengembalian barang dan perhitungan denda

// Mengambil ID transaksi dari URL
$id = (int)($_GET['id'] ?? 0);

// Mengambil data transaksi yang belum selesai
$t = $id
    ? q(
        "SELECT t.*, p.nama pel
         FROM transaksi t
         JOIN pelanggan p ON p.id = t.pelanggan_id
         WHERE t.id = ? AND t.status <> 'Selesai'",
        [$id]
    )->fetch()
    : null;

// Jika transaksi ditemukan
if ($t):

    // Menghitung denda keterlambatan
    $den = denda($t, time());
?>

    <!-- Form Pengembalian Barang -->
    <div class="card">

        <h3>
            Pengembalian #<?= e($t['id']) ?>
            - <?= e($t['pel']) ?>
        </h3>

        <p>
            Batas:
            <b><?= e($t['batas_pengembalian']) ?></b>
            <br>

            Waktu sekarang:
            <b><?= date('Y-m-d H:i:s') ?></b>
            <br>

            Status:
            <?= badge($t) ?>
            <br>

            Denda keterlambatan:
            <b><?= rp($den) ?></b>
        </p>

        <!-- Daftar Barang yang Disewa -->
        <ul>

            <?php
            $detail = q(
                "SELECT d.*, p.nama, p.gambar
                 FROM detail_transaksi d
                 JOIN peralatan p ON p.id = d.peralatan_id
                 WHERE transaksi_id = ?",
                [$id]
            )->fetchAll();
            ?>

            <?php foreach ($detail as $d): ?>

                <li class="it">

                    <img
                        src="<?= e(foto($d['gambar'])) ?>"
                        alt=""
                    >

                    <?= e($d['nama']) ?>
                    x <?= e($d['jumlah']) ?>

                </li>

            <?php endforeach; ?>

        </ul>

        <!-- Form Konfirmasi Pengembalian -->
        <form
            method="post"
            onsubmit="return confirm('Konfirmasi pengembalian?')"
        >

            <input
                type="hidden"
                name="id"
                value="<?= e($id) ?>"
            >

            <label>Kondisi barang</label>

            <select name="kondisi">

                <option value="Baik">
                    Baik
                </option>

                <option value="Rusak">
                    Rusak
                </option>

            </select>

            <button>
                Konfirmasi pengembalian
            </button>

        </form>

    </div>

<?php else: ?>

    <!-- Daftar Transaksi yang Belum Dikembalikan -->
    <div class="card">

        <h3>Pilih transaksi</h3>

        <div class="w">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Batas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $transaksi = q(
                        "SELECT t.*, p.nama pel
                         FROM transaksi t
                         JOIN pelanggan p ON p.id = t.pelanggan_id
                         WHERE t.status <> 'Selesai'
                         ORDER BY batas_pengembalian"
                    )->fetchAll();
                    ?>

                    <?php foreach ($transaksi as $t): ?>

                        <tr>

                            <!-- Nomor Transaksi -->
                            <td>
                                #<?= e($t['id']) ?>
                            </td>

                            <!-- Nama Pelanggan -->
                            <td>
                                <?= e($t['pel']) ?>
                            </td>

                            <!-- Batas Pengembalian -->
                            <td>
                                <?= e($t['batas_pengembalian']) ?>
                            </td>

                            <!-- Status Transaksi -->
                            <td>
                                <?= badge($t) ?>
                            </td>

                            <!-- Tombol Proses -->
                            <td>

                                <a
                                    class="btn"
                                    href="?p=kembali&id=<?= e($t['id']) ?>"
                                >
                                    Proses
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <!-- Jika Tidak Ada Transaksi -->
                    <?php if (!$transaksi): ?>

                        <tr>
                            <td colspan="5">
                                Tidak ada transaksi yang perlu dikembalikan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

<?php endif; ?>
