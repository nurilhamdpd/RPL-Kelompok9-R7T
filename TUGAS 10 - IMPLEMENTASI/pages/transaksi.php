<?php
// pages/transaksi.php
// Form untuk membuat transaksi penyewaan baru

// Mengambil data pelanggan
$pelanggan = q("
    SELECT *
    FROM pelanggan
    ORDER BY nama
")->fetchAll();

// Mengambil data peralatan yang tersedia dan dalam kondisi baik
$peralatan = q("
    SELECT *
    FROM peralatan
    WHERE stok > 0
      AND kondisi = 'Baik'
    ORDER BY nama
")->fetchAll();
?>

<div class="card">
    <h3>Transaksi sewa baru</h3>

    <form method="post" id="f">

        <!-- Pilihan pelanggan -->
        <label>Pelanggan</label>
        <select name="pelanggan" required>
            <option value="">- pilih -</option>

            <?php foreach ($pelanggan as $r): ?>
                <option value="<?= e($r['id']) ?>">
                    <?= e($r['nama'] . ' - ' . $r['no_kontak']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Tanggal mulai dan durasi sewa -->
        <div class="row">
            <div>
                <label>Tanggal &amp; jam mulai</label>
                <input
                    type="datetime-local"
                    name="mulai"
                    value="<?= date('Y-m-d\TH:i') ?>"
                    required
                >
            </div>

            <div>
                <label>Durasi (1-7 hari)</label>
                <input
                    type="number"
                    name="durasi"
                    min="1"
                    max="7"
                    value="1"
                    required
                >
            </div>
        </div>

        <!-- Daftar peralatan yang dapat disewa -->
        <div class="w">
            <table>
                <tr>
                    <th>Barang</th>
                    <th>Stok</th>
                    <th>Harga/hari</th>
                    <th>Jumlah</th>
                </tr>

                <?php foreach ($peralatan as $r): ?>
                    <tr>
                        <td>
                            <?= item_cell($r) ?>
                        </td>

                        <td>
                            <?= e($r['stok']) ?>
                        </td>

                        <td>
                            <?= rp($r['harga_sewa']) ?>
                        </td>

                        <td>
                            <input
                                type="number"
                                min="0"
                                max="<?= e($r['stok']) ?>"
                                value="0"
                                name="qty[<?= e($r['id']) ?>]"
                                data-h="<?= e($r['harga_sewa']) ?>"
                            >
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($peralatan)): ?>
                    <tr>
                        <td colspan="4">
                            Belum ada peralatan yang tersedia untuk disewa.
                        </td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

        <!-- Tombol simpan transaksi -->
        <button>Hitung &amp; simpan</button>

    </form>
</div>

<!-- JavaScript transaksi -->
<script src="assets/js/transaksi.js"></script>
