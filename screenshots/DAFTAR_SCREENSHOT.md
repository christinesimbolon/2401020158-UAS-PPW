# Daftar Screenshot Laporan UAS Paket D

Screenshot diambil dari aplikasi yang dijalankan secara lokal (`http://127.0.0.1:8000`) pada 31 Desember 2026.

- `asli/` — file tangkapan layar asli 1920×1080 (utuh, tanpa potongan).
- `siap-pakai/` — potongan area jendela browser (1100×732, JPG) yang dipakai di laporan.

## Screenshot yang dipakai di laporan (Gambar 1–9)

| Gambar | File di `siap-pakai/` | File asli di `asli/` | Isi |
|---|---|---|---|
| Gambar 1 | `01-admin-daftar-awal.jpg` | `01-admin-daftar-awal.png` | Daftar ruang admin: RG001 Lab Komputer (Gedung Teknik), RG002 Ruang Seminar (Gedung Rektorat), menu Tambah Ruang, tombol Edit/Hapus. |
| Gambar 2 | `03-admin-filter-rektorat.jpg` | `03-admin-filter-rektorat.png` | Admin memfilter Gedung Rektorat: hanya RG002 tampil, aksi tulis tetap ada. |
| Gambar 3 | `04-admin-cari-filter-seminar-rektorat.jpg` | `04-admin-cari-filter-seminar-rektorat.png` | Admin cari Seminar + filter Gedung Rektorat: hanya RG002 tampil. |
| Gambar 4 | `05-admin-tambah-rg003.jpg` | `05-admin-tambah-rg003.png` | Tambah RG003 Ruang Rapat (Gedung Teknik): pesan sukses, data menjadi 3 ruang. |
| Gambar 5 | `06-admin-edit-rg003.jpg` | `06-admin-edit-rg003.png` | Edit RG003 menjadi Ruang Rapat Utama: pesan berhasil diperbarui. |
| Gambar 6 | `07-admin-hapus-rg003.jpg` | `07-admin-hapus-rg003.png` | Hapus RG003: pesan sukses, daftar kembali berisi RG001 dan RG002. |
| Gambar 7 | `09-admin-duplikat-rg001.jpg` | `09-admin-duplikat-rg001.png` | Validasi kode duplikat RG001: pesan kode sudah digunakan tampil di form. |
| Gambar 8 | `11-pembaca-cari-komputer.jpg` | `11-pembaca-cari-komputer.png` | Pembaca mencari Komputer: hanya RG001 tampil, tanpa menu Tambah dan kolom Aksi. |
| Gambar 9 | `13-pembaca-403-create.jpg` | `13-pembaca-403-create.png` | Pembaca membuka `/ruang/create`: halaman 403 - Akses Ditolak. |

## Screenshot tambahan (tidak dimasukkan ke grid laporan)

| File di `asli/` | Isi |
|---|---|
| `02-admin-cari-seminar.png` | Admin mencari Seminar: hanya RG002 tampil. |
| `08-admin-daftar-setelah-hapus.png` | Daftar admin setelah RG003 dihapus (2 ruang). |
| `10-pembaca-daftar-awal.png` | Daftar ruang sebagai pembaca setelah login. |
| `12-pembaca-cari-filter-komputer-teknik.png` | Pembaca cari Komputer + filter Gedung Teknik. |
| `14-pembaca-403-edit.png` | Pembaca membuka `/ruang/1/edit`: halaman 403 - Akses Ditolak. |
| `15-git-push.png` | Terminal: commit `01bee45` berhasil di-push ke GitHub. |
