<?php

header("Content-Type: application/json");

try {

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../classes/mahasiswa.php';

    // Memeriksa metode request
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);

        echo json_encode([
            "status" => "error",
            "message" => "Metode request tidak diizinkan"
        ]);

        exit;
    }

    // Membuat objek Mahasiswa
    $mahasiswa = new Mahasiswa($koneksi);

    // Jika parameter ID tersedia
    if (isset($_GET['id'])) {

        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "ID mahasiswa tidak valid"
            ]);

            exit;
        }

        $data = $mahasiswa->getById($id);

        if (!$data) {
            http_response_code(404);

            echo json_encode([
                "status" => "error",
                "message" => "Data mahasiswa tidak ditemukan"
            ]);

            exit;
        }

        echo json_encode([
            "status" => "success",
            "message" => "Data mahasiswa berhasil diambil",
            "data" => $data
        ], JSON_PRETTY_PRINT);

    } else {

        $data = $mahasiswa->getAll();

        echo json_encode([
            "status" => "success",
            "message" => "Data mahasiswa berhasil diambil",
            "total" => count($data),
            "data" => $data
        ], JSON_PRETTY_PRINT);
    }

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Terjadi kesalahan pada server atau database"
    ], JSON_PRETTY_PRINT);

}

?>