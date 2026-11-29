<?php

class Mahasiswa
{
    private $koneksi;

    public function __construct($db)
    {
        $this->koneksi = $db;
    }

    // Mengambil seluruh data mahasiswa
    public function getAll()
    {
        $query = $this->koneksi->query(
            "SELECT * FROM mahasiswa ORDER BY id DESC"
        );

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data berdasarkan ID
    public function getById($id)
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM mahasiswa WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan data mahasiswa
    public function insert($npm, $nama, $jurusan, $jenis_kelamin)
    {
        $stmt = $this->koneksi->prepare(
            "INSERT INTO mahasiswa (npm, nama, jurusan, jenis_kelamin)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $npm,
            $nama,
            $jurusan,
            $jenis_kelamin
        ]);
    }

    // Mengubah data mahasiswa
    public function update($id, $npm, $nama, $jurusan, $jenis_kelamin)
    {
        $stmt = $this->koneksi->prepare(
            "UPDATE mahasiswa
             SET npm = ?, nama = ?, jurusan = ?, jenis_kelamin = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $npm,
            $nama,
            $jurusan,
            $jenis_kelamin,
            $id
        ]);
    }
    // Menghapus data mahasiswa
    public function delete($id)
    {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM mahasiswa WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}