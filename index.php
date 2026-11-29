<?php
require_once 'config/koneksi.php';

// Menghitung jumlah mahasiswa
$query = $koneksi->query("SELECT COUNT(*) AS total FROM mahasiswa");
$total = $query->fetch(PDO::FETCH_ASSOC)['total'];

// Menghitung mahasiswa laki-laki
$queryL = $koneksi->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE jenis_kelamin = 'Laki-laki'");
$laki = $queryL->fetch(PDO::FETCH_ASSOC)['total'];

// Menghitung mahasiswa perempuan
$queryP = $koneksi->query("SELECT COUNT(*) AS total FROM mahasiswa WHERE jenis_kelamin = 'Perempuan'");
$perempuan = $queryP->fetch(PDO::FETCH_ASSOC)['total'];

// Mengambil data mahasiswa
$data = $koneksi->query("SELECT * FROM mahasiswa ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Data - Data Mahasiswa</title>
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

<main class="container">

    <section class="intro">
        <div>
            <p class="eyebrow">PENGELOLAAN DATA AKADEMIK</p>
            <h1>Data Mahasiswa</h1>
            <p class="subtitle">
                Informasi dan daftar mahasiswa yang terdaftar dalam sistem.
            </p>
        </div>

        <div class="date-label">
            STUDENT DATABASE<br>
            <strong>2026</strong>
        </div>
    </section>

    <section class="statistics">

        <div class="stat-item">
            <p>Total Mahasiswa</p>
            <h2><?= $total ?></h2>
            <span>Seluruh data terdaftar</span>
        </div>

        <div class="stat-item">
            <p>Laki-laki</p>
            <h2><?= $laki ?></h2>
            <span>Mahasiswa</span>
        </div>

        <div class="stat-item">
            <p>Perempuan</p>
            <h2><?= $perempuan ?></h2>
            <span>Mahasiswi</span>
        </div>

    </section>

    <section class="data-section">

        <div class="section-heading">
            <div>
                <p class="eyebrow">DATABASE / 01</p>
                <h2>Daftar Mahasiswa</h2>
                <p class="section-desc">
                    Berikut merupakan data mahasiswa yang tersimpan.
                </p>
            </div>

            <a href="tambah.php" class="add-button">
                <span>+</span> Tambah Data
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NPM</th>
                        <th>NAMA MAHASISWA</th>
                        <th>JURUSAN</th>
                        <th>JENIS KELAMIN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($data) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($data as $mhs): ?>

                        <tr>
                            <td class="number"><?= $no++ ?></td>

                            <td class="npm">
                                <?= htmlspecialchars($mhs['npm']) ?>
                            </td>

                            <td class="student-name">
                                <?= htmlspecialchars($mhs['nama']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($mhs['jurusan']) ?>
                            </td>

                            <td>
                                <span class="gender">
                                    <?= htmlspecialchars($mhs['jenis_kelamin']) ?>
                                </span>
                            </td>

                            <td class="actions">
                                <a href="edit.php?id=<?= $mhs['id'] ?>">Edit</a>

                                <span>/</span>

                                <a href="hapus.php?id=<?= $mhs['id'] ?>"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span>MENAMPILKAN DATA MAHASISWA</span>
            <span><?= $total ?> DATA TERSIMPAN</span>
        </div>

    </section>

</main>

<footer class="footer">
    <span>RUANG DATA © 2026</span>
    <span>Sistem Informasi Data Mahasiswa</span>
</footer>

</body>
</html>