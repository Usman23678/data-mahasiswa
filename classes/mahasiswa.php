<?php

class Mahasiswa
{
    private $koneksi;

    public function __construct($db)
    {
        $this->koneksi = $db;
    }

    public function getAll()
    {
        $query = $this->koneksi->query(
            "SELECT * FROM mahasiswa ORDER BY id DESC"
        );

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM mahasiswa WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}