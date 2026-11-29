<?php
require_once 'config/koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    header("Location: index.php");
    exit;
}

// Mengambil data mahasiswa berdasarkan ID
$stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mhs) {
    header("Location: index.php");
    exit;
}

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
            $sql = "UPDATE mahasiswa SET
                    npm = :npm,
                    nama = :nama,
                    jurusan = :jurusan,
                    jenis_kelamin = :jenis_kelamin
                    WHERE id = :id";

            $stmt = $koneksi->prepare($sql);

            $stmt->execute([
                ':npm' => $npm,
                ':nama' => $nama,
                ':jurusan' => $jurusan,
                ':jenis_kelamin' => $jenis_kelamin,
                ':id' => $id
            ]);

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
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Data Mahasiswa</h2>
    <a href="index.php">Dashboard</a>
</div>

<div class="main-content">

    <div class="header">
        <h1>Edit Mahasiswa</h1>
        <p>Ubah informasi data mahasiswa</p>
    </div>

    <div class="table-container">

        <?php if ($pesan != ""): ?>
            <p style="color:red; margin-bottom:15px;">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>NPM</label>
            <input type="text" name="npm"
                value="<?= htmlspecialchars($mhs['npm']) ?>" required>

            <br><br>

            <label>Nama Mahasiswa</label>
            <input type="text" name="nama"
                value="<?= htmlspecialchars($mhs['nama']) ?>" required>

            <br><br>

            <label>Jurusan</label>
            <input type="text" name="jurusan"
                value="<?= htmlspecialchars($mhs['jurusan']) ?>" required>

            <br><br>

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki"
                    <?= $mhs['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    <?= $mhs['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>
                    Perempuan
                </option>
            </select>

            <br><br>

            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="index.php" class="btn">Kembali</a>

        </form>

    </div>

</div>

</body>
</html>