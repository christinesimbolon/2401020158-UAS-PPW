# Daftar Screenshot untuk Laporan UAS Paket D

Simpan screenshot asli dari aplikasi yang sedang berjalan di folder ini dengan nama file seperti di bawah (format PNG/JPG).
Tangkap **seluruh jendela browser** (termasuk address bar/URL) pada zoom 100–110%, tanpa tab atau notifikasi lain.

| No | Nama file yang disarankan | Isi yang harus terlihat |
|---|---|---|
| 1 | `01-daftar-admin.png` | Halaman `/ruang` setelah login admin: RG001 Lab Komputer (Gedung Teknik), RG002 Ruang Seminar (Gedung Rektorat), menu **Tambah Ruang**, tombol **Edit** dan **Hapus**. |
| 2 | `02-filter-rektorat-admin.png` | Admin memilih **Gedung Rektorat** lalu klik **Cari**: hanya RG002 yang tampil, URL memuat `gedung_id=2`, tombol aksi tulis masih ada. |
| 3 | `03-tambah-rg003.png` | Setelah tambah **RG003 – Ruang Rapat** (Gedung Teknik): pesan *Ruang berhasil ditambahkan.*, baris RG003 tampil, jumlah data 3 ruang. |
| 4 | `04-edit-rg003.png` | Setelah edit RG003 menjadi **Ruang Rapat Utama**: pesan *Ruang berhasil diperbarui.* dan nama baru tampil di tabel. |
| 5 | `05-hapus-rg003.png` | Setelah hapus RG003: pesan *Ruang berhasil dihapus.* dan daftar kembali hanya RG001 & RG002. |
| 6 | `06-validasi-duplikat-rg001.png` | Form tambah setelah mengirim kode **RG001**: pesan *Kode ruang sudah digunakan, silakan pakai kode lain.* tampil. |
| 7 | `07-pembaca-cari-seminar.png` | Login pembaca, cari **Seminar**: hanya RG002 tampil; tidak ada menu Tambah, kolom Aksi, tombol Edit/Hapus. URL memuat `cari=Seminar`. |
| 8 | `08-pembaca-cari-filter.png` | Login pembaca, cari **Seminar** + filter **Gedung Rektorat**: hanya RG002 tampil; URL memuat `cari=Seminar` dan `gedung_id=2`. |
| 9 | `09-pembaca-403.png` | Pembaca membuka `http://127.0.0.1:8000/ruang/create`: halaman **403 - Akses Ditolak** dengan pesan *Akses ditolak. Anda tidak memiliki hak untuk mengakses halaman ini.* |

## Catatan

- Data akhir harus kembali ke **RG001** dan **RG002** sebelum merekam/mengambil screenshot penutup.
- Untuk laporan, minimal 6 gambar utama (No. 1, 2, 3, 6, 7, 9); No. 4, 5, dan 8 melengkapi bukti CRUD dan kombinasi filter.
- Setelah file screenshot terkumpul, kirimkan ke saya (atau sebutkan nama & NIM) agar draf laporan diisi menjadi versi final.
