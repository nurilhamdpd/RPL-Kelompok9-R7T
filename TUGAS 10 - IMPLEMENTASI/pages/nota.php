<?php
// pages/nota.php
// Nota penyewaan yang dapat dicetak

// Mengambil data transaksi dan informasi pelanggan
$t = q(
    "SELECT t.*, p.nama pel, p.no_kontak
     FROM transaksi t
     JOIN pelanggan p ON p.id = t.pelanggan_id
     WHERE t.id = ?",
    [(int)($_GET['id'] ?? 0)]
)->fetch();

// Kembali ke halaman riwayat jika transaksi tidak ditemukan
if (!$t) {
    go('riwayat');
}

// Mengambil data pengembalian jika tersedia
$rt = q(
    "SELECT * FROM pengembalian WHERE transaksi_id = ?",
    [$t['id']]
)->fetch();

// Mengambil nama kasir
$kasirNota = q(
    "SELECT nama FROM pengguna WHERE id = ?",
    [$t['kasir_id']]
)->fetch();

// Mengambil rincian barang yang disewa
$detail = q(
    "SELECT d.*, p.nama
     FROM detail_transaksi d
     JOIN peralatan p ON p.id = d.peralatan_id
     WHERE transaksi_id = ?",
    [$t['id']]
)->fetchAll();
?>

<!-- Nota Penyewaan -->
<div class="card">

    <h3>
        Nota Sewa #<?= e($t['id']) ?>
    </h3>

    <!-- Informasi Transaksi -->
    <p>

        Pelanggan:
        <?= e($t['pel']) ?>
        (<?= e($t['no_kontak']) ?>)

        <br>

        Mulai:
        <?= e($t['tanggal_mulai']) ?>
        - <?= e($t['durasi_hari']) ?> hari

        <br>

        Batas pengembalian:
        <b>
            <?= e($t['batas_pengembalian']) ?>
        </b>

        <br>

        Kasir:
        <?= e($kasirNota['nama'] ?? '-') ?>

        <br>

        Status:
        <?= badge($t) ?>

        <!-- Informasi Pengembalian -->
        <?php if ($rt): ?>

            <br>

            Dikembalikan:
            <?= e($rt['waktu_aktual']) ?>

            (<?= e($rt['kondisi_barang']) ?>),

            denda
            <?= rp($rt['denda']) ?>

        <?php endif; ?>

    </p>


    <!-- Rincian Barang Sewa -->
    <div class="w">

        <table>

            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jml</th>
                    <th>Harga/hari</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($detail as $d): ?>

                    <tr>

                        <!-- Nama Barang -->
                        <td>
                            <?= e($d['nama']) ?>
                        </td>

                        <!-- Jumlah Barang -->
                        <td>
                            <?= e($d['jumlah']) ?>
                        </td>

                        <!-- Harga Sewa per Hari -->
                        <td>
                            <?= rp($d['harga_digunakan']) ?>
                        </td>

                        <!-- Subtotal -->
                        <td>
                            <?= rp($d['subtotal']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <!-- Total Biaya -->
                <tr>
                    <th colspan="3">
                        Total
                    </th>

                    <th>
                        <?= rp($t['total_biaya']) ?>
                    </th>
                </tr>

            </tbody>

        </table>

    </div>


    <!-- Tombol Cetak Nota -->
    <button
        class="np"
        onclick="window.print()"
    >
        Cetak nota
    </button>

</div>
