<?php
require_once 'config/koneksi.php';

$pesan = "";
$npm = "";
$nama = "";
$jurusan = "";
$jenis_kelamin = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $npm = trim($_POST['npm'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

    if (empty($npm) || empty($nama) || empty($jurusan) || empty($jenis_kelamin)) {

        $pesan = "Semua data wajib diisi!";

    } else {

        try {
            $sql = "INSERT INTO mahasiswa
                    (npm, nama, jurusan, jenis_kelamin)
                    VALUES (:npm, :nama, :jurusan, :jenis_kelamin)";

            $stmt = $koneksi->prepare($sql);

            $stmt->execute([
                ':npm' => $npm,
                ':nama' => $nama,
                ':jurusan' => $jurusan,
                ':jenis_kelamin' => $jenis_kelamin
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $pesan = "Gagal menambahkan data. Periksa kembali data yang dimasukkan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Ruang Data</title>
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
            <p class="eyebrow">DATABASE / 01</p>
            <h1>Tambah Mahasiswa<span>.</span></h1>
            <p class="subtitle">
                Lengkapi informasi berikut untuk mendaftarkan mahasiswa baru.
            </p>
        </div>

        <a href="index.php" class="back-link">
            ← Kembali ke Dashboard
        </a>
    </section>

    <section class="form-card">

        <div class="form-heading">
            <div>
                <h2>Informasi Mahasiswa</h2>
                <p>Isi seluruh kolom dengan data yang benar.</p>
            </div>

            <span class="form-number">FORM / 01</span>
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
                    placeholder="Masukkan NPM mahasiswa"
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
                    placeholder="Masukkan nama lengkap"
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
                    placeholder="Masukkan jurusan"
                    value="<?= htmlspecialchars($jurusan) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>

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
                    Simpan Data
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