# Data Mahasiswa
Website sederhana untuk pengelolaan data mahasiswa menggunakan PHP Native dan MySQL.

## Deskripsi
Data Mahasiswa merupakan aplikasi berbasis web yang digunakan untuk mengelola informasi mahasiswa. Aplikasi ini menyediakan fitur CRUD (Create, Read, Update, Delete) untuk menambahkan, menampilkan, mengubah, dan menghapus data mahasiswa.

Aplikasi dikembangkan menggunakan konsep Object-Oriented Programming (OOP) serta menyediakan API untuk menampilkan data mahasiswa dalam format JSON.

## Fitur
- Menampilkan data mahasiswa.
- Menambahkan data mahasiswa.
- Mengubah data mahasiswa.
- Menghapus data mahasiswa.
- Menampilkan ringkasan jumlah mahasiswa.
- Menyediakan API dalam format JSON.
- Menggunakan PDO untuk koneksi database.
- Menggunakan Docker dan Docker Compose untuk menjalankan aplikasi.

## Teknologi
- PHP Native 8.2
- MySQL 8.0
- PDO
- HTML
- CSS
- Docker
- Docker Compose
- Git dan GitHub

## Struktur Folder
```text
dashboard-mahasiswa/
├── api/
│   └── mahasiswa.php
├── assets/
│   └── style.css
├── classes/
│   └── mahasiswa.php
├── config/
│   └── koneksi.php
├── Dockerfile
├── docker-compose.yml
├── db_mahasiswa.sql
├── edit.php
├── hapus.php
├── index.php
├── tambah.php
└── README.md
```

## Instalasi Menggunakan XAMPP
1. Salin folder proyek ke direktori `htdocs`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin.
4. Buat database dengan nama `db_mahasiswa`.
5. Import file `db_mahasiswa.sql`.
6. Buka browser dan akses:

```text
http://localhost/dashboard-mahasiswa
```

## Menjalankan Menggunakan Docker
Pastikan Docker Desktop sudah berjalan.

1. Buka terminal pada folder proyek.
2. Jalankan perintah:

```bash
docker compose up --build -d
```

3. Tunggu sampai container web dan database berjalan.
4. Buka aplikasi melalui browser:

```text
http://localhost:8080
```

Untuk melihat status container:

```bash
docker compose ps
```

Untuk menghentikan container:

```bash
docker compose stop
```

Untuk menjalankan kembali container:

```bash
docker compose start
```

## API
Aplikasi menyediakan endpoint API untuk mengambil seluruh data mahasiswa dalam format JSON.

Endpoint:

```text
http://localhost:8080/api/mahasiswa.php
```

## Database
Nama database: `db_mahasiswa`

Tabel utama: `mahasiswa`

Kolom:
- `id`
- `npm`
- `nama`
- `jurusan`
- `jenis_kelamin`
- `created_at`

## Pengembang
Proyek ini dibuat sebagai tugas Komprehensif Pemrograman dengan tujuan menerapkan pengembangan aplikasi web, konsep OOP, API, serta containerization menggunakan Docker.