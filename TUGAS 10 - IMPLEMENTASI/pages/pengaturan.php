<?php
// pages/pengaturan.php
// Pengaturan harga sewa dan tarif denda (Admin)

// Mengambil seluruh data peralatan
$peralatan = q(
    "SELECT * FROM peralatan ORDER BY nama"
)->fetchAll();
?>

<!-- Form Pengaturan Harga dan Denda -->
<div class="card">

    <h3>
        Harga sewa &amp; tarif denda
    </h3>

    <form method="post">

        <!-- Pengaturan Tarif dan Ambang Waktu -->
        <div class="row">

            <!-- Tarif Denda -->
            <div>

                <label>
                    Tarif denda per jam (Rp)
                </label>

                <input
                    type="number"
                    name="tarif"
                    min="0"
                    value="<?= e(cfg('tarif_denda_per_jam', 50000)) ?>"
                    required
                >

            </div>

            <!-- Ambang Status Mendekati -->
            <div>

                <label>
                    Ambang "Sedang Berjalan" (jam)
                </label>

                <input
                    type="number"
                    name="ambang"
                    min="1"
                    value="<?= e(cfg('ambang_mendekati_jam', 24)) ?>"
                    required
                >

            </div>

        </div>


        <!-- Daftar Harga Sewa Peralatan -->
        <div class="w">

            <table>

                <thead>
                    <tr>
                        <th>Peralatan</th>
                        <th>Harga sewa / hari (Rp)</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($peralatan as $r): ?>

                        <tr>

                            <!-- Nama Peralatan -->
                            <td>
                                <?= e($r['nama']) ?>
                            </td>

                            <!-- Harga Sewa -->
                            <td>

                                <input
                                    type="number"
                                    min="0"
                                    name="harga[<?= e($r['id']) ?>]"
                                    value="<?= e($r['harga_sewa']) ?>"
                                >

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <!-- Jika Tidak Ada Peralatan -->
                    <?php if (!$peralatan): ?>

                        <tr>
                            <td colspan="2">
                                Belum ada data peralatan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- Tombol Simpan -->
        <button>
            Simpan pengaturan
        </button>

    </form>


    <!-- Informasi Pengaturan -->
    <small>
        Denda dibulatkan ke atas per jam.
        Perubahan harga tidak mengubah transaksi yang sudah ada.
    </small>

</div>
