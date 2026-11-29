<?php

header("Content-Type: application/json");

require_once '../config/koneksi.php';

try {

    $query = $koneksi->query("SELECT * FROM mahasiswa ORDER BY id DESC");

    $data = $query->fetchAll(PDO::FETCH_ASSOC);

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