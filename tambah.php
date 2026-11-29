<?php
require_once 'config/koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $npm = trim($_POST['npm']);
    $nama = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);
    $jenis_kelamin = $_POST['jenis_kelamin'];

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
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Data Mahasiswa</h2>
    <a href="index.php">Dashboard</a>
</div>

<div class="main-content">

    <div class="header">
        <h1>Tambah Mahasiswa</h1>
        <p>Masukkan data mahasiswa baru</p>
    </div>

    <div class="table-container">

        <?php if ($pesan != ""): ?>
            <p style="color:red; margin-bottom:15px;">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>NPM</label>
            <input type="text" name="npm" required>

            <br><br>

            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" required>

            <br><br>

            <label>Jurusan</label>
            <input type="text" name="jurusan" required>

            <br><br>

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>

            <br><br>

            <button type="submit" class="btn">Simpan Data</button>

            <a href="index.php" class="btn">Kembali</a>

        </form>

    </div>

</div>

</body>
</html>