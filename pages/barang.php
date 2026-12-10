
<?php

// Proses tambah, edit, dan hapus barang
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah' || $aksi === 'edit') {

        $nama = trim($_POST['nama'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $hargaBeli = (int) ($_POST['harga_beli'] ?? 0);
        $hargaJual = (int) ($_POST['harga_jual'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? -1);

        // Validasi data
        if (
            $nama === '' ||
            $kategori === '' ||
            $hargaBeli <= 0 ||
            $hargaJual <= 0 ||
            $stok < 0
        ) {
            $_SESSION['flash'] = 'Data tidak valid. Periksa kembali input!';
        } elseif ($hargaJual < $hargaBeli) {
            $_SESSION['flash'] = 'Harga jual tidak boleh lebih rendah dari harga beli!';
        } else {

            if ($aksi === 'tambah') {

                $id = $_SESSION['next_barang_id'];

                $_SESSION['barang'][] = new Barang(
                    $id,
                    $nama,
                    $kategori,
                    $hargaBeli,
                    $hargaJual,
                    $stok
                );

                $_SESSION['next_barang_id']++;

                $_SESSION['flash'] = 'Barang berhasil ditambahkan!';

            } else {

                $id = (int) ($_POST['id'] ?? 0);

                foreach ($_SESSION['barang'] as $barang) {

                    if ($barang->getId() == $id) {

                        $barang->updateBarang(
                            $nama,
                            $kategori,
                            $hargaBeli,
                            $hargaJual,
                            $stok
                        );

                        $_SESSION['flash'] = 'Barang berhasil diperbarui!';
                        break;
                    }
                }
            }
        }

    } elseif ($aksi === 'hapus') {

        $id = (int) ($_POST['id'] ?? 0);

        foreach ($_SESSION['barang'] as $key => $barang) {

            if ($barang->getId() == $id) {

                unset($_SESSION['barang'][$key]);

                $_SESSION['flash'] = 'Barang berhasil dihapus!';
                break;
            }
        }

    }

    header('Location: index.php?page=barang');
    exit;
}

// Mengambil pesan pemberitahuan
$pesan = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Mencari barang yang akan diedit
$editBarang = null;

if (isset($_GET['edit'])) {

    foreach ($_SESSION['barang'] as $barang) {

        if ($barang->getId() == (int) $_GET['edit']) {
            $editBarang = $barang;
            break;
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Fungsi format rupiah
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

?>

<div class="page-heading">
    <div>
        <h3>Data Barang</h3>
        <p>Kelola informasi dan persediaan barang minimarket.</p>
    </div>
</div>

<?php if ($pesan): ?>
    <div class="alert alert-info">
        <?= htmlspecialchars($pesan) ?>
    </div>
<?php endif; ?>


<!-- FORM BARANG -->

<div class="content-card mb-4">

    <div class="card-heading">
        <div>
            <h5>
                <?= $editBarang ? 'Edit Barang' : 'Tambah Barang Baru' ?>
            </h5>
            <p>Masukkan informasi barang dengan benar.</p>
        </div>
    </div>

    <form method="POST" action="index.php?page=barang">

        <input
            type="hidden"
            name="aksi"
            value="<?= $editBarang ? 'edit' : 'tambah' ?>"
        >

        <?php if ($editBarang): ?>
            <input
                type="hidden"
                name="id"
                value="<?= $editBarang->getId() ?>"
            >
        <?php endif; ?>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Nama Barang</label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Contoh: Susu UHT"
                    value="<?= $editBarang ? htmlspecialchars($editBarang->getNama()) : '' ?>"
                    required
                >
            </div>

            <div class="col-md-6">
                <label class="form-label">Kategori</label>

                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>

                    <?php
                    $kategoriList = [
                        'Sembako',
                        'Makanan',
                        'Minuman',
                        'Perlengkapan',
                        'Lainnya'
                    ];

                    foreach ($kategoriList as $kategori):
                    ?>

                        <option
                            value="<?= $kategori ?>"
                            <?= ($editBarang && $editBarang->getKategori() == $kategori) ? 'selected' : '' ?>
                        >
                            <?= $kategori ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Harga Beli</label>

                <input
                    type="number"
                    name="harga_beli"
                    class="form-control"
                    min="1"
                    value="<?= $editBarang ? $editBarang->getHargaBeli() : '' ?>"
                    required
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Harga Jual</label>

                <input
                    type="number"
                    name="harga_jual"
                    class="form-control"
                    min="1"
                    value="<?= $editBarang ? $editBarang->getHargaJual() : '' ?>"
                    required
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Stok Barang</label>

                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    min="0"
                    value="<?= $editBarang ? $editBarang->getStok() : '' ?>"
                    required
                >
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">

            <button type="submit" class="btn btn-success">
                <?= $editBarang ? 'Simpan Perubahan' : 'Tambah Barang' ?>
            </button>

            <?php if ($editBarang): ?>

                <a href="index.php?page=barang" class="btn btn-secondary">
                    Batal
                </a>

            <?php endif; ?>

        </div>

    </form>

</div>


<!-- TABEL DATA BARANG -->

<div class="content-card">

    <div class="card-heading">
        <div>
            <h5>Daftar Barang</h5>
            <p>Seluruh barang yang tersedia di minimarket.</p>
        </div>

        <span class="badge text-bg-success">
            <?= count($_SESSION['barang']) ?> Produk
        </span>
    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($_SESSION['barang']) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($_SESSION['barang'] as $barang): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($barang->getNama()) ?>
                                </strong>
                            </td>

                            <td><?= htmlspecialchars($barang->getKategori()) ?></td>

                            <td><?= rupiah($barang->getHargaBeli()) ?></td>

                            <td><?= rupiah($barang->getHargaJual()) ?></td>

                            <td>
                                <span class="badge text-bg-light">
                                    <?= $barang->getStok() ?>
                                </span>
                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a
                                        href="index.php?page=barang&edit=<?= $barang->getId() ?>"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <form method="POST" action="index.php?page=barang"
                                          class="delete-form">

                                        <input type="hidden" name="aksi" value="hapus">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $barang->getId() ?>"
                                        >

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data barang.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
