# Aplikasi Daftar Ruang Kampus (Paket D)

UAS Praktikum Pemrograman Web (INF11197) — Laravel 12 + MySQL/MariaDB, tampilan HTML sederhana **tanpa CSS**.

Aplikasi menyimpan data ruang kampus beserta gedungnya. Entitas induk **Gedung** memiliki banyak **Ruang** (`hasMany`), dan satu **Ruang** dimiliki satu **Gedung** (`belongsTo`).

## Fitur

- Login dan logout berbasis session; password disimpan sebagai hash bcrypt.
- Dua role: **admin** (lihat, tambah, edit, hapus ruang) dan **pembaca** (hanya lihat, cari, filter).
- Pembatasan akses di server: route tulis `/ruang/create`, `POST /ruang`, `/ruang/{id}/edit`, `PUT /ruang/{id}`, `DELETE /ruang/{id}` dilindungi middleware `auth` + `role:admin`. Pembaca yang membuka URL tersebut mendapat **403 Forbidden**.
- CRUD ruang lengkap (Create, Read, Update, Delete).
- Pencarian GET berdasarkan nama ruang (`?cari=...`) dan filter gedung (`?gedung_id=...`), keduanya dapat digabung.
- Validasi server: kode wajib & unik, nama wajib, `gedung_id` harus ada di tabel `gedungs`.
- Form memakai CSRF token (`@csrf`), output Blade memakai `{{ }}` (aman dari XSS).

## Struktur Data

| Tabel | Kolom |
|---|---|
| `gedungs` | `id`, `nama`, `created_at`, `updated_at` |
| `ruangs` | `id`, `kode` (unik), `nama`, `gedung_id` (FK ke `gedungs.id`), `created_at`, `updated_at` |
| `users` | `id`, `name`, `email`, `password`, `role` (`admin`/`pembaca`), ... |

Data awal (seeder):

| Kode | Nama | Gedung |
|---|---|---|
| RG001 | Lab Komputer | Gedung Teknik |
| RG002 | Ruang Seminar | Gedung Rektorat |

## Akun Uji

| Role | Nama | Email | Password |
|---|---|---|---|
| admin | Admin Fasilitas | `admin@ruang.test` | `admin123` |
| pembaca | Pembaca Ruang | `pembaca@ruang.test` | `pembaca123` |

## Kebutuhan

- PHP 8.2 (XAMPP: `C:\xampp\php\php.exe`)
- Composer 2.x
- MySQL/MariaDB dari XAMPP (`C:\xampp\mysql\bin`)
- Browser (Chrome/Edge/Firefox)

## Cara Menjalankan Aplikasi Lokal

### 1. Jalankan MySQL

Di komputer ini, data MySQL bawaan XAMPP (`C:\xampp\mysql\data`) mengalami kerusakan tabel sistem (`mysql.proxies_priv`), sehingga project memakai **instance database terisolasi**:

- Data directory: `C:\xampp\mysql\data_ppw`
- Port: `3306`
- Database: `uas_ppw`
- User: `root` tanpa password

Cara termudah: **klik dua kali `jalankan-mysql.bat`** di folder project, lalu biarkan jendelanya tetap terbuka.

Atau lewat terminal PowerShell:

```powershell
C:\xampp\mysql\bin\mysqld.exe --defaults-file="C:\xampp\mysql\data_ppw\my.ini" --standalone
```

Cek MySQL sudah siap:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -h 127.0.0.1 -P 3306 -e "SHOW DATABASES;"
```

Database `uas_ppw` harus muncul. (Jika MySQL sudah berjalan, lewati langkah ini.)

### 2. Jalankan Laravel

Cara termudah: **klik dua kali `jalankan-aplikasi.bat`** di folder project.

Atau lewat terminal:

```powershell
cd "C:\UAS PPW"
php artisan serve --host=127.0.0.1 --port=8000
```

Biarkan terminal tetap terbuka. Jika berhasil akan muncul `Server running on [http://127.0.0.1:8000]`.

### 3. Buka di browser

Buka `http://127.0.0.1:8000` (otomatis diarahkan ke `http://127.0.0.1:8000/login`), lalu login memakai akun uji di atas.

## Jika Database Perlu Dibuat Ulang

> Perintah di bawah hanya untuk database lokal `uas_ppw` milik project ini. Jangan dijalankan pada database bersama.

Jika data directory `C:\xampp\mysql\data_ppw` belum ada, buat ulang instance MySQL terisolasi:

```powershell
C:\xampp\mysql\bin\mysql_install_db.exe --datadir="C:\xampp\mysql\data_ppw" --port=3306
```

Setelah MySQL berjalan, buat database lalu jalankan migrasi + seeder:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -h 127.0.0.1 -P 3306 -e "CREATE DATABASE IF NOT EXISTS uas_ppw CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
cd "C:\UAS PPW"
php artisan migrate --seed --force
```

## Daftar Route Utama

| Method | URL | Nama Route | Akses | Fungsi |
|---|---|---|---|---|
| GET | `/login` | `login` | tamu | Form login |
| POST | `/login` | `login.proses` | tamu | Proses login |
| POST | `/logout` | `logout` | login | Logout |
| GET | `/ruang` | `ruang.index` | admin & pembaca | Daftar + pencarian + filter |
| GET | `/ruang/create` | `ruang.create` | admin | Form tambah |
| POST | `/ruang` | `ruang.store` | admin | Simpan ruang baru |
| GET | `/ruang/{ruang}/edit` | `ruang.edit` | admin | Form edit |
| PUT | `/ruang/{ruang}` | `ruang.update` | admin | Simpan perubahan |
| DELETE | `/ruang/{ruang}` | `ruang.destroy` | admin | Hapus ruang |

Contoh pencarian & filter:

- `http://127.0.0.1:8000/ruang?cari=Seminar`
- `http://127.0.0.1:8000/ruang?gedung_id=2` (2 = Gedung Rektorat)
- `http://127.0.0.1:8000/ruang?cari=Seminar&gedung_id=2`

## Alur MVC

1. **Route** (`routes/web.php`) menerima request dan mengarahkan ke controller.
2. **Middleware** (`auth`, `role:admin`) memeriksa login dan hak akses di server.
3. **Controller** (`app/Http/Controllers/RuangController.php`, `AuthController.php`) memvalidasi input dan memanggil model.
4. **Model** (`app/Models/Gedung.php`, `Ruang.php`, `User.php`) berinteraksi dengan database lewat Eloquent ORM.
5. **View** (`resources/views/ruangs/*.blade.php`, `auth/login.blade.php`) menampilkan data dengan Blade.

## Masalah yang Ditemukan dan Diperbaiki

1. **MySQL XAMPP tidak bisa start.** Tabel sistem `mysql.proxies_priv` di data directory lama rusak. Solusi: membuat instance database terisolasi `C:\xampp\mysql\data_ppw` berisi database `uas_ppw` tanpa menyentuh data lama.
2. **Potensi XSS pada dialog konfirmasi hapus.** Versi awal `resources/views/ruangs/index.blade.php` menyisipkan `{{ $ruang->kode }}` ke dalam atribut `onsubmit` (konteks JavaScript). Jika kode berisi tanda kutip, JavaScript bisa rusak/berpotensi disalahgunakan. Perbaikan: pesan konfirmasi dibuat statis (`'Yakin ingin menghapus ruang ini?'`) sehingga tidak ada data pengguna yang masuk ke JavaScript.

## Catatan

- Tampilan sengaja memakai HTML sederhana tanpa CSS sesuai soal UAS.
- File `.env` tidak di-commit ke Git (berisi konfigurasi lokal); gunakan `.env.example` sebagai contoh.
