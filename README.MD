# Aplikasi Manajemen Apotek

Aplikasi Manajemen Apotek merupakan aplikasi berbasis web yang dibuat menggunakan **PHP Native dan MariaDB**. Aplikasi ini digunakan untuk mengelola data kategori obat dan data obat melalui fitur CRUD (Create, Read, Update, Delete).

## Informasi Proyek

- Nama Proyek: Aplikasi Manajemen Apotek
- Mata Kuliah: Aplikasi Berbasis Platform
- Program Studi: Teknik Informatika
- Institusi: STMIK Lombok
- Dosen Pengampu: Saepul Bahri, S.Kom.

## Teknologi yang Digunakan

- PHP Native
- MariaDB
- MySQL
- HTML
- CSS

## Fitur Aplikasi

### 1. Dashboard
Menampilkan halaman utama aplikasi serta jumlah kategori obat dan jumlah obat yang tersimpan di database.

### 2. Manajemen Kategori Obat
- Menambahkan kategori obat.
- Menampilkan daftar kategori obat.
- Mengubah data kategori obat.
- Menghapus kategori obat.

### 3. Manajemen Data Obat
- Menambahkan data obat.
- Menampilkan daftar obat.
- Mengubah data obat.
- Menghapus data obat.

## Struktur Folder

```text
aplikasi-apotek/
├── assets/
│   └── style.css
├── config/
│   └── koneksi.php
├── kategori/
│   ├── index.php
│   ├── tambah.php
│   ├── edit.php
│   └── hapus.php
├── obat/
│   ├── index.php
│   ├── tambah.php
│   ├── edit.php
│   └── hapus.php
└── index.php
```

## Cara Menjalankan Aplikasi

1. Pastikan PHP dan MariaDB sudah terpasang.
2. Siapkan database dengan nama `db_apotek`.
3. Buat tabel `kategori_obat` dan `obat` sesuai struktur database proyek.
4. Sesuaikan konfigurasi koneksi database pada `config/koneksi.php`.
5. Tempatkan folder proyek pada direktori website lokal.
6. Jalankan server lokal.
7. Buka aplikasi melalui browser.

## Tujuan Proyek

Proyek ini dibuat sebagai praktik penerapan konsep basis data dan pengembangan aplikasi berbasis platform menggunakan PHP Native dan MariaDB, khususnya dalam implementasi operasi CRUD.

---

**Dikembangkan oleh:**  
Almi Ainun Nisa  
Mahasiswa Teknik Informatika – STMIK Lombok
