# Aset IT — Unit Rumah Sakit

Aplikasi web CodeIgniter 4 untuk mencatat aset IT (komputer, printer, switch, keyboard, dan perangkat lain) dalam satu tabel MySQL.

## Yang dibutuhkan

- PHP 8.2 atau lebih baru, dengan ekstensi `intl`, `mbstring`, `mysqli`, dan `curl`
- Composer
- MySQL atau MariaDB

## Menjalankan

1. Salin pengaturan jika file `.env` belum ada. Berkas `.env.example` sudah berisi MySQL lokal (database `aset_it_rs`, user `root`, tanpa password):

```bash
copy .env.example .env
```

2. Sesuaikan kredensial di `.env` jika MySQL Anda berbeda. Contoh isinya:

```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = aset_it_rs
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

3. Buat database, lalu buat tabel lewat migration:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS aset_it_rs CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
php spark key:generate
php spark migrate
```

4. (Opsional) Isi data contoh:

```bash
php spark db:seed AsetSeeder
```

5. Jalankan server:

```bash
php spark serve
```

Buka [http://localhost:8080](http://localhost:8080).

## Fitur

- Daftar aset, tambah, ubah, dan hapus
- Validasi server: kode, nama, dan lokasi wajib; kode unik; kondisi hanya `baik` atau `rusak`
- Isian form tetap ada jika validasi gagal
- Pesan sukses setelah simpan, ubah, dan hapus
- Konfirmasi sebelum data dihapus
- `created_at` dan `update_at` diisi otomatis oleh model
- Pencarian, saringan kondisi dan lokasi, urutan kolom, halaman, dan ringkasan per lokasi
