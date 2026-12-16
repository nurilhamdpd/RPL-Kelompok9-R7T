
<?php
// pages/peralatan.php
// Pengelolaan data peralatan, stok, gambar, deskripsi, dan spesifikasi

// Mengambil data peralatan jika Admin sedang melakukan edit
$ed = ($admin && isset($_GET['edit']))
    ? q(
        "SELECT * FROM peralatan WHERE id = ?",
        [$_GET['edit']]
    )->fetch()
    : null;

// Mengambil kata kunci pencarian
$k = $_GET['k'] ?? '';

// Mengambil data peralatan berdasarkan pencarian
$peralatan = q(
    "SELECT * FROM peralatan
     WHERE nama LIKE ? OR kategori LIKE ?
     ORDER BY nama",
    ["%$k%", "%$k%"]
)->fetchAll();
?>

<!-- Form Tambah dan Ubah Peralatan -->
<?php if ($admin): ?>

    <div class="card">

        <h3>
            <?= $ed ? 'Ubah' : 'Tambah' ?> peralatan
        </h3>

        <form
            method="post"
            enctype="multipart/form-data"
        >

            <!-- ID Peralatan -->
            <input
                type="hidden"
                name="id"
                value="<?= $ed['id'] ?? '' ?>"
            >

            <!-- Nama dan Kategori -->
            <div class="row">

                <div>
                    <label>Nama</label>

                    <input
                        name="nama"
                        required
                        value="<?= e($ed['nama'] ?? '') ?>"
                    >
                </div>

                <div>
                    <label>Kategori</label>

                    <input
                        name="kategori"
                        value="<?= e($ed['kategori'] ?? '') ?>"
                    >
                </div>

            </div>


            <!-- Stok, Harga, dan Kondisi -->
            <div class="row">

                <div>
                    <label>Stok</label>

                    <input
                        name="stok"
                        type="number"
                        min="0"
                        required
                        value="<?= $ed['stok'] ?? 0 ?>"
                    >
                </div>

                <div>
                    <label>Harga sewa / hari</label>

                    <input
                        name="harga"
                        type="number"
                        min="0"
                        required
                        value="<?= $ed['harga_sewa'] ?? 0 ?>"
                    >
                </div>

                <div>
                    <label>Kondisi</label>

                    <select name="kondisi">

                        <?php foreach (['Baik', 'Rusak'] as $c): ?>

                            <option
                                value="<?= e($c) ?>"
                                <?= ($ed['kondisi'] ?? 'Baik') == $c
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= e($c) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

            </div>


            <!-- Deskripsi Peralatan -->
            <label>
                Deskripsi singkat
            </label>

            <textarea
                name="deskripsi"
                rows="2"
            ><?= e($ed['deskripsi'] ?? '') ?></textarea>


            <!-- Spesifikasi Peralatan -->
            <label>
                Spesifikasi lengkap (satu poin per baris, contoh: Kapasitas: 4 orang)
            </label>

            <textarea
                name="spesifikasi"
                rows="5"
            ><?= e($ed['spesifikasi'] ?? '') ?></textarea>


            <!-- Upload Gambar -->
            <label>
                Gambar (JPG / PNG / WEBP, maksimal 2 MB)
            </label>

            <input
                type="file"
                name="gambar"
                id="gb"
                accept="image/jpeg,image/png,image/webp"
            >

            <!-- Pratinjau Gambar -->
            <img
                id="pv"
                class="pv"
                src="<?= e(foto($ed['gambar'] ?? '')) ?>"
                alt="Pratinjau gambar"
            >

            <!-- Hapus Gambar Saat Ini -->
            <?php if (!empty($ed['gambar'])): ?>

                <label>
                    <input
                        type="checkbox"
                        name="hapus_gambar"
                        style="width: auto;"
                    >

                    Hapus gambar saat ini
                </label>

            <?php endif; ?>


            <!-- Tombol Simpan -->
            <button>
                Simpan
            </button>

        </form>

    </div>


    <!-- JavaScript Pratinjau Gambar -->
    <script>
        document.getElementById('gb').onchange = function () {

            if (this.files[0]) {

                document.getElementById('pv').src =
                    URL.createObjectURL(this.files[0]);

            }

        };
    </script>

<?php endif; ?>


<!-- Form Pencarian Peralatan -->
<div class="card">

    <form>

        <input
            type="hidden"
            name="p"
            value="peralatan"
        >

        <input
            name="k"
            placeholder="Cari nama / kategori"
            value="<?= e($k) ?>"
        >

    </form>

</div>


<!-- Daftar Peralatan -->
<div class="cards">

    <?php foreach ($peralatan as $r): ?>

        <?php
        // Memeriksa ketersediaan stok dan kondisi peralatan
        $nok = $r['stok'] < 1 || $r['kondisi'] != 'Baik';
        ?>

        <div class="card pc">

            <!-- Gambar Peralatan -->
            <img
                src="<?= e(foto($r['gambar'])) ?>"
                alt="<?= e($r['nama']) ?>"
                loading="lazy"
            >

            <!-- Nama dan Kategori -->
            <h4>
                <?= e($r['nama']) ?>
            </h4>

            <small>
                <?= e($r['kategori']) ?>
            </small>


            <!-- Harga dan Status Stok -->
            <p>

                <b>
                    <?= rp($r['harga_sewa']) ?>
                </b>

                / hari

                <br>

                <span class="b <?= $nok ? 'Terlambat' : 'Aktif' ?>">

                    <?php if ($r['kondisi'] != 'Baik'): ?>

                        Kondisi <?= e($r['kondisi']) ?>

                    <?php elseif ($r['stok'] < 1): ?>

                        Stok habis

                    <?php else: ?>

                        Stok <?= e($r['stok']) ?>

                    <?php endif; ?>

                </span>

            </p>


            <!-- Deskripsi Peralatan -->
            <?php if ($r['deskripsi']): ?>

                <p>
                    <?= nl2br(e($r['deskripsi'])) ?>
                </p>

            <?php endif; ?>


            <!-- Spesifikasi Lengkap -->
            <?php $sp = spek_list($r['spesifikasi']); ?>

            <?php if ($sp): ?>

                <details>

                    <summary>
                        Spesifikasi lengkap
                    </summary>

                    <ul>

                        <?php foreach ($sp as $l): ?>

                            <li>
                                <?= e($l) ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </details>

            <?php endif; ?>


            <!-- Tombol Aksi Khusus Admin -->
            <?php if ($admin): ?>

                <div class="np">

                    <a
                        class="btn"
                        href="?p=peralatan&edit=<?= e($r['id']) ?>"
                    >
                        Ubah
                    </a>

                    <form
                        method="post"
                        style="display: inline;"
                        onsubmit="return confirm('Hapus data ini?')"
                    >

                        <button
                            class="red"
                            name="hapus"
                            value="<?= e($r['id']) ?>"
                            style="width: auto; padding: 6px 10px; margin: 0;"
                        >
                            Hapus
                        </button>

                    </form>

                </div>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>


    <!-- Jika Data Tidak Ditemukan -->
    <?php if (!$peralatan): ?>

        <div class="card">
            Data peralatan tidak ditemukan.
        </div>

    <?php endif; ?>

</div>
