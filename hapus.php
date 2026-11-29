<?php

require_once 'config/koneksi.php';
require_once 'classes/mahasiswa.php';

// Membuat objek Mahasiswa
$mahasiswa = new Mahasiswa($koneksi);

$id = $_GET['id'] ?? null;

if ($id && ctype_digit((string)$id)) {

    try {

        // Menghapus data menggunakan method delete()
        $mahasiswa->delete($id);

    } catch (PDOException $e) {

        die("Gagal menghapus data mahasiswa.");

    }
}

header("Location: index.php");
exit;

?>