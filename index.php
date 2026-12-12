<?php

require_once 'config/koneksi.php';
require_once 'classes/Barang.php';

$barang = new Barang($conn);
$pesan = "";
$editData = null;

// Proses tambah, edit, dan hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    switch ($aksi) {

        case 'tambah':

            $berhasil = $barang->tambahBarang(
                trim($_POST['kode_barang'] ?? ''),
                trim($_POST['nama_barang'] ?? ''),
                trim($_POST['kategori'] ?? ''),
                $_POST['jumlah'] ?? '',
                trim($_POST['satuan'] ?? ''),
                trim($_POST['kondisi'] ?? ''),
                trim($_POST['lokasi'] ?? '')
            );

            $pesan = $berhasil
                ? "Barang berhasil ditambahkan!"
                : "Gagal menambahkan barang. Periksa data atau kode barang.";

            break;

        case 'edit':

            $berhasil = $barang->ubahBarang(
                $_POST['id_barang'] ?? 0,
                trim($_POST['kode_barang'] ?? ''),
                trim($_POST['nama_barang'] ?? ''),
                trim($_POST['kategori'] ?? ''),
                $_POST['jumlah'] ?? '',
                trim($_POST['satuan'] ?? ''),
                trim($_POST['kondisi'] ?? ''),
                trim($_POST['lokasi'] ?? '')
            );

            $pesan = $berhasil
                ? "Data barang berhasil diperbarui!"
                : "Gagal memperbarui data barang.";

            break;

        case 'hapus':

            $berhasil = $barang->hapusBarang(
                $_POST['id_barang'] ?? 0
            );

            $pesan = $berhasil
                ? "Barang berhasil dihapus!"
                : "Gagal menghapus barang.";

            break;

        default:
            $pesan = "Aksi tidak dikenal.";
            break;
    }
}

// Mengambil data untuk diedit
if (isset($_GET['edit'])) {
    $editData = $barang->ambilBarang($_GET['edit']);
}

$dataBarang = $barang->tampilkanBarang();
$totalBarang = $barang->hitungBarang();

function aman($data) {
    return htmlspecialchars(
        (string) $data,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Pengelolaan Inventaris Barang</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

    <header>
        <h1>Sistem Pengelolaan Inventaris Barang</h1>
        <p>Aplikasi untuk mengelola data inventaris barang</p>
        <p>Aplikasi pencatatan dan pengelolaan data inventaris barang</p>
    </header>

    <section class="dashboard">

        <div class="card">
            <h3>Total Jenis Barang</h3>
            <h2><?php echo aman($totalBarang); ?></h2>
        </div>

    </section>

    <?php if ($pesan != ""): ?>

        <div class="pesan">
            <?php echo aman($pesan); ?>
        </div>

    <?php endif; ?>

    <section class="form-section">

        <h2>
            <?php echo $editData ? "Edit Data Barang" : "Tambah Data Barang"; ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="aksi"
                value="<?php echo $editData ? 'edit' : 'tambah'; ?>">

            <?php if ($editData): ?>
                <input type="hidden" name="id_barang"
                    value="<?php echo aman($editData['id_barang']); ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div>
                    <label>Kode Barang</label>
                    <input type="text" name="kode_barang"
                        value="<?php echo aman($editData['kode_barang'] ?? ''); ?>"
                        required>
                </div>

                <div>
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang"
                        value="<?php echo aman($editData['nama_barang'] ?? ''); ?>"
                        required>
                </div>

                <div>
                    <label>Kategori</label>
                    <input type="text" name="kategori"
                        value="<?php echo aman($editData['kategori'] ?? ''); ?>"
                        required>
                </div>

                <div>
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" min="0"
                        value="<?php echo aman($editData['jumlah'] ?? ''); ?>"
                        required>
                </div>

                <div>
                    <label>Satuan</label>
                    <input type="text" name="satuan"
                        value="<?php echo aman($editData['satuan'] ?? ''); ?>"
                        required>
                </div>

                <div>
                    <label>Kondisi</label>
                    <select name="kondisi" required>
                        <option value="">Pilih kondisi</option>

                        <option value="Baik"
                            <?php echo (($editData['kondisi'] ?? '') == 'Baik') ? 'selected' : ''; ?>>
                            Baik
                        </option>

                        <option value="Rusak Ringan"
                            <?php echo (($editData['kondisi'] ?? '') == 'Rusak Ringan') ? 'selected' : ''; ?>>
                            Rusak Ringan
                        </option>

                        <option value="Rusak Berat"
                            <?php echo (($editData['kondisi'] ?? '') == 'Rusak Berat') ? 'selected' : ''; ?>>
                            Rusak Berat
                        </option>

                    </select>
                </div>

                <div>
                    <label>Lokasi</label>
                    <input type="text" name="lokasi"
                        value="<?php echo aman($editData['lokasi'] ?? ''); ?>"
                        required>
                </div>

            </div>

            <button type="submit">
                <?php echo $editData ? "Simpan Perubahan" : "Simpan Barang"; ?>
            </button>

            <?php if ($editData): ?>
                <a href="index.php" class="btn-batal">Batal</a>
            <?php endif; ?>

        </form>

    </section>

    <section class="table-section">

        <h2>Data Inventaris Barang</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($dataBarang && mysqli_num_rows($dataBarang) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($dataBarang)): ?>

                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo aman($row['kode_barang']); ?></td>
                                <td><?php echo aman($row['nama_barang']); ?></td>
                                <td><?php echo aman($row['kategori']); ?></td>
                                <td><?php echo aman($row['jumlah']); ?></td>
                                <td><?php echo aman($row['satuan']); ?></td>
                                <td><?php echo aman($row['kondisi']); ?></td>
                                <td><?php echo aman($row['lokasi']); ?></td>

                                <td>
                                    <div class="aksi">

                                        <a class="btn-edit"
                                            href="index.php?edit=<?php echo aman($row['id_barang']); ?>">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus barang ini?');">

                                            <input type="hidden" name="aksi" value="hapus">

                                            <input type="hidden" name="id_barang"
                                                value="<?php echo aman($row['id_barang']); ?>">

                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9">Belum ada data barang.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <footer>
        <p>Sistem Pengelolaan Inventaris Barang | Pemrograman Web 2</p>
    </footer>

</div>

</body>
</html>