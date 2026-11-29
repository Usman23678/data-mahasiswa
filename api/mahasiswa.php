<?php

header("Content-Type: application/json");

require_once '../config/koneksi.php';
require_once '../classes/mahasiswa.php';

try {

    // Membuat objek Mahasiswa
    $mahasiswa = new Mahasiswa($koneksi);

    // Mengambil seluruh data mahasiswa
    $data = $mahasiswa->getAll();

    echo json_encode([
        "status" => "success",
        "message" => "Data mahasiswa berhasil diambil",
        "total" => count($data),
        "data" => $data
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Gagal mengambil data mahasiswa"
    ]);

}

?>