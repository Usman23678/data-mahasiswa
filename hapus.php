<?php
require_once 'config/koneksi.php';

$id = $_GET['id'] ?? null;

if ($id && ctype_digit((string)$id)) {

    try {
        $stmt = $koneksi->prepare("DELETE FROM mahasiswa WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Gagal menghapus data mahasiswa.");
    }
}

header("Location: index.php");
exit;
?>