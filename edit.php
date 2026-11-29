<?php

require_once 'config/koneksi.php';
require_once 'classes/mahasiswa.php';

// Membuat objek Mahasiswa
$mahasiswa = new Mahasiswa($koneksi);

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    header("Location: index.php");
    exit;
}

// Mengambil data menggunakan method getById()
$mhs = $mahasiswa->getById($id);

if (!$mhs) {
    header("Location: index.php");
    exit;
}

$pesan = "";

$npm = $mhs['npm'];
$nama = $mhs['nama'];
$jurusan = $mhs['jurusan'];
$jenis_kelamin = $mhs['jenis_kelamin'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $npm = trim($_POST['npm'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

    if (empty($npm) || empty($nama) || empty($jurusan) || empty($jenis_kelamin)) {

        $pesan = "Semua data wajib diisi!";

    } else {

        try {

            // Mengubah data menggunakan method update()
            $mahasiswa->update(
                $id,
                $npm,
                $nama,
                $jurusan,
                $jenis_kelamin
            );

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            $pesan = "Gagal mengubah data mahasiswa.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Ruang Data</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="navbar">
    <div class="brand">
        <span class="brand-icon">R</span>
        <span>ruang<span class="brand-light">data</span></span>
    </div>

    <div class="navbar-info">
        SISTEM INFORMASI MAHASISWA
    </div>
</header>

<main class="container form-page">

    <section class="form-intro">
        <div>
            <p class="eyebrow">DATABASE / 02</p>
            <h1>Edit Mahasiswa<span>.</span></h1>
            <p class="subtitle">
                Perbarui informasi mahasiswa yang sudah terdaftar.
            </p>
        </div>

        <a href="index.php" class="back-link">
            ← Kembali ke Dashboard
        </a>
    </section>

    <section class="form-card">

        <div class="form-heading">
            <div>
                <h2>Perbarui Informasi</h2>
                <p>Silakan ubah data mahasiswa pada kolom berikut.</p>
            </div>

            <span class="form-number">EDIT / 02</span>
        </div>

        <?php if ($pesan != ""): ?>
            <div class="form-alert">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label for="npm">Nomor Pokok Mahasiswa (NPM)</label>
                <input
                    type="text"
                    id="npm"
                    name="npm"
                    value="<?= htmlspecialchars($npm) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="nama">Nama Mahasiswa</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="<?= htmlspecialchars($nama) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input
                    type="text"
                    id="jurusan"
                    name="jurusan"
                    value="<?= htmlspecialchars($jurusan) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>

                    <option value="Laki-laki"
                        <?= $jenis_kelamin == 'Laki-laki' ? 'selected' : '' ?>>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        <?= $jenis_kelamin == 'Perempuan' ? 'selected' : '' ?>>
                        Perempuan
                    </option>

                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="submit-button">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="cancel-button">
                    Batal
                </a>
            </div>

        </form>

    </section>

</main>

<footer class="footer">
    <span>RUANG DATA © 2026</span>
    <span>Sistem Informasi Data Mahasiswa</span>
</footer>

</body>
</html>