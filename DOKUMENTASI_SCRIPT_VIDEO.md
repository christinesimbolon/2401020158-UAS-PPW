# Script Rekaman Video UAS Praktikum Pemrograman Web — Paket D (Daftar Ruang Kampus)

**Perkiraan durasi:** ± 7 menit
**Cara membaca:** Teks dalam `[tanda kurung siku]` adalah arahan gerakan di layar (tidak diucapkan). Teks dalam tanda kutip adalah narasi yang diucapkan. Ganti `[Nama Anda]` dan `[NIM Anda]` dengan data Anda.

---

## Persiapan sebelum merekam

1. Nyalakan `jalankan-mysql.bat`, lalu `jalankan-aplikasi.bat`. Biarkan kedua jendela tetap terbuka.
2. Pastikan data awal hanya RG001 dan RG002 (lihat README bagian "Jika Database Perlu Dibuat Ulang" bila perlu reset lokal).
3. Buka browser di `http://127.0.0.1:8000/login`, zoom 100–110%, tutup tab dan notifikasi lain.
4. Siapkan OBS: Display Capture / Window Capture browser + mikrofon. Resolusi 1280×720 atau 1920×1080.
5. Rekam dalam satu video berurutan (Pengujian 1 sampai 10) atau beberapa klip terpisah.

---

## BAGIAN PEMBUKA (0:00 – 0:30)

`[Tampilkan dua jendela terminal: jendela MySQL dan jendela Laravel yang bertuliskan Server running on http://127.0.0.1:8000. Beri jeda 2 detik, lalu pindah ke jendela browser di halaman login.]`

> "Assalamualaikum warahmatullahi wabarakatuh. Saya [Nama Anda], NIM [NIM Anda]. Video ini adalah demonstrasi UAS Praktikum Pemrograman Web, Paket D, yaitu aplikasi Daftar Ruang Kampus menggunakan framework Laravel dan database MySQL. Saat ini aplikasi sudah berjalan secara lokal di alamat 127.0.0.1 port 8000. Di layar terlihat jendela MySQL dan server Laravel yang sedang berjalan."

---

## PENGUJIAN 1 — LOGIN ADMIN (0:30 – 1:00)

`[Di halaman login, klik kolom Email dan ketik admin@ruang.test. Klik kolom Password dan ketik admin123. Klik tombol Login.]`

> "Pertama, saya login sebagai admin. Saya memasukkan email admin@ruang.test dan password admin123, lalu klik Login."

`[Tunggu halaman /ruang terbuka. Sorot pesan di atas form, nama user di navigasi, lalu tabel.]`

> "Login berhasil. Muncul pesan berhasil login sebagai Admin Fasilitas. Di bagian atas terlihat menu Daftar Ruang, Tambah Ruang, dan tombol Logout. Pada tabel juga tersedia tombol Edit dan Hapus. Ini adalah Pengujian pertama, Login Admin."

---

## PENGUJIAN 2 — MENAMPILKAN DATA RUANG (1:00 – 1:25)

`[Arahkan kursor ke tabel, dari kolom No sampai Aksi. Tunjuk baris RG001 dan RG002.]`

> "Kedua, halaman daftar ruang menampilkan data awal. Terlihat RG001 Lab Komputer berada di Gedung Teknik, dan RG002 Ruang Seminar berada di Gedung Rektorat. Nama gedung ini diambil dari relasi tabel gedung dan ruang menggunakan Eloquent, yaitu satu gedung memiliki banyak ruang dan satu ruang dimiliki oleh satu gedung. Jumlah data ada dua ruang."

---

## PENGUJIAN 3 — PENCARIAN RUANG (1:25 – 1:50)

`[Klik kotak "Cari nama ruang", ketik Seminar. Pastikan dropdown Gedung masih "-- Semua Gedung --". Klik tombol Cari.]`

> "Ketiga, saya mencari ruang dengan kata kunci Seminar."

`[Tunjuk address bar yang memuat ?cari=Seminar, lalu tunjuk baris RG002 dan tulisan jumlah data.]`

> "Hasilnya hanya RG002 Ruang Seminar di Gedung Rektorat yang tampil, dan di alamat URL terlihat parameter cari sama dengan Seminar."

---

## PENGUJIAN 4 — FILTER GEDUNG (1:50 – 2:15)

`[Klik link Reset. Klik dropdown Gedung, pilih Gedung Rektorat. Klik tombol Cari.]`

> "Keempat, saya mengosongkan pencarian lalu memilih filter Gedung Rektorat."

`[Tunjuk address bar yang memuat gedung_id=2, lalu tunjuk baris RG002 dan dropdown yang tetap terpilih Gedung Rektorat.]`

> "Hasilnya hanya RG002 Ruang Seminar yang tampil, sesuai dengan gedungnya."

---

## PENGUJIAN 5 — KOMBINASI PENCARIAN DAN FILTER (2:15 – 2:45)

`[Klik Reset. Ketik Seminar di kotak Cari nama ruang. Pilih Gedung Rektorat di dropdown. Klik Cari.]`

> "Kelima, saya menggabungkan pencarian Seminar dengan filter Gedung Rektorat."

`[Tunjuk address bar yang memuat cari=Seminar dan gedung_id=2, lalu tunjuk baris RG002.]`

> "Hasilnya tetap RG002 Ruang Seminar. Jadi pencarian dan filter dapat digunakan bersamaan."

---

## PENGUJIAN 6 — TAMBAH RUANG (2:45 – 3:30)

`[Klik Reset. Klik link Tambah Ruang di navigasi (atau + Tambah Ruang).]`

> "Keenam, sebagai admin saya menambah ruang baru."

`[Isi Kode Ruang: RG003. Isi Nama Ruang: Ruang Rapat. Pilih Gedung: Gedung Teknik. Klik Simpan.]`

> "Saya mengisi kode RG003, nama Ruang Rapat, dan memilih Gedung Teknik, lalu klik Simpan."

`[Tunggu kembali ke /ruang. Sorot pesan sukses dan baris RG003 di tabel.]`

> "Data berhasil ditambahkan, muncul pesan Ruang berhasil ditambahkan, dan baris RG003 Ruang Rapat tampil di tabel. Jumlah data sekarang tiga ruang."

---

## PENGUJIAN 7 — EDIT RUANG (3:30 – 4:05)

`[Pada baris RG003, klik link Edit. Tunggu halaman "Edit Ruang: RG003" terbuka.]`

> "Ketujuh, saya mengedit data RG003."

`[Klik kolom Nama Ruang, hapus "Ruang Rapat", ketik "Ruang Rapat Utama". Pastikan Kode tetap RG003 dan Gedung tetap Gedung Teknik. Klik Simpan Perubahan.]`

> "Saya mengubah nama ruang menjadi Ruang Rapat Utama, lalu klik Simpan Perubahan."

`[Tunggu kembali ke /ruang. Sorot pesan sukses dan baris RG003 yang sudah berubah.]`

> "Perubahan berhasil, muncul pesan Ruang berhasil diperbarui, dan nama RG003 di tabel sudah menjadi Ruang Rapat Utama."

---

## PENGUJIAN 8 — HAPUS RUANG (4:05 – 4:35)

`[Pada baris RG003, klik tombol Hapus. Biarkan dialog konfirmasi terlihat 2–3 detik, lalu klik OK.]`

> "Kedelapan, saya menghapus data RG003. Sistem menampilkan konfirmasi, saya klik OK."

`[Tunggu kembali ke /ruang. Sorot pesan sukses dan tabel yang kembali berisi 2 baris.]`

> "Muncul pesan Ruang berhasil dihapus, dan baris RG003 hilang dari tabel. Data kembali menjadi dua ruang, yaitu RG001 dan RG002."

---

## PENGUJIAN 9 — VALIDASI KODE DUPLIKAT (4:35 – 5:20)

`[Klik Tambah Ruang. Isi Kode Ruang: RG001. Isi Nama Ruang: Ruang Duplikat. Pilih Gedung: Gedung Teknik. Klik Simpan.]`

> "Kesembilan, saya menguji validasi kode duplikat. Saya mencoba menambah ruang dengan kode RG001 yang sudah ada, nama Ruang Duplikat, dan Gedung Teknik, lalu klik Simpan."

`[Tunggu halaman form muncul lagi dengan kotak error di atas dan pesan di bawah kolom Kode Ruang. Sorot keduanya.]`

> "Sistem menolak dan menampilkan pesan Kode ruang sudah digunakan, silakan pakai kode lain. Data tidak tersimpan."

`[Klik link Kembali ke daftar. Tunjuk baris RG001 dan jumlah data.]`

> "Kembali ke daftar ruang, data RG001 tetap Lab Komputer dan jumlah data tetap dua. Jadi data awal tetap utuh."

---

## PENGUJIAN 10 — HAK AKSES PEMBACA (5:20 – 6:50)

`[Klik tombol Logout. Tunggu halaman login muncul dengan pesan "Anda telah logout."]`

> "Kesepuluh, saya menguji hak akses pembaca. Saya logout dari akun admin."

`[Isi Email: pembaca@ruang.test. Isi Password: pembaca123. Klik Login.]`

> "Lalu login menggunakan akun pembaca, dengan email pembaca@ruang.test dan password pembaca123."

`[Di halaman /ruang, sorot nama "Pembaca Ruang (pembaca)" di navigasi, lalu sorot tabel: tidak ada kolom Aksi, tidak ada menu Tambah Ruang, tidak ada Edit/Hapus.]`

> "Setelah login, pembaca dapat melihat daftar ruang, tetapi tidak ada menu Tambah Ruang, tidak ada kolom Aksi, dan tidak ada tombol Edit maupun Hapus."

`[Ketik Seminar di kotak Cari nama ruang, klik Cari. Tunjuk hasil RG002. Klik Reset, pilih Gedung Rektorat, klik Cari. Tunjuk hasil RG002. Klik Reset, isi Seminar, pilih Gedung Rektorat, klik Cari. Tunjuk hasil RG002.]`

> "Pembaca juga dapat melakukan pencarian dan filter. Pencarian Seminar, filter Gedung Rektorat, dan kombinasi keduanya tetap menampilkan RG002 Ruang Seminar."

`[Klik address bar browser, ketik http://127.0.0.1:8000/ruang/create, tekan Enter. Tampilkan halaman 403 - Akses Ditolak.]`

> "Sekarang saya mencoba membuka alamat form tambah ruang secara langsung. Server menolak dengan halaman 403 Akses Ditolak."

`[Klik address bar, ketik http://127.0.0.1:8000/ruang/1/edit, tekan Enter. Tampilkan halaman 403 - Akses Ditolak.]`

> "Saya juga mencoba membuka alamat form edit ruang secara langsung, dan server kembali menolak dengan 403 Akses Ditolak."

`[Klik link Kembali ke Daftar Ruang. Tunjuk tabel yang tetap berisi RG001 dan RG002 serta tulisan jumlah data 2 ruang.]`

> "Kembali ke daftar ruang, data tetap dua ruang dan tidak ada perubahan. Jadi pembatasan akses dilakukan di server, bukan hanya menyembunyikan tombol."

---

## BAGIAN MASALAH DAN PERBAIKAN (opsional, 6:50 – 7:15)

`[Tampilkan jendela MySQL dan jendela Laravel, atau tampilkan file README bagian "Masalah yang Ditemukan dan Diperbaiki".]`

> "Selama pengerjaan, ada dua masalah yang ditemukan dan diperbaiki. Pertama, MySQL bawaan XAMPP tidak bisa dijalankan karena tabel sistemnya rusak, sehingga saya membuat database terisolasi khusus project ini. Kedua, pada tampilan awal, dialog konfirmasi hapus menyisipkan kode ruang ke dalam JavaScript sehingga berpotensi disalahgunakan. Saya perbaiki menjadi pesan konfirmasi statis. Kedua masalah sudah diperbaiki dan diuji ulang."

---

## BAGIAN PENUTUP (7:15 – 7:35)

`[Tampilkan kembali halaman daftar ruang sebagai pembaca.]`

> "Demikian demonstrasi UAS Praktikum Pemrograman Web Paket D, Daftar Ruang Kampus. Berdasarkan pengujian, login admin dan pembaca berfungsi, data ruang dan relasi gedung tampil dengan benar, pencarian dan filter dapat digunakan bersamaan, admin dapat menambah, mengubah, dan menghapus ruang, validasi kode duplikat berjalan, dan pembaca tidak dapat mengakses fitur tulis. Terima kasih."

---

## Catatan penting

- Ucapkan narasi penutup **hanya jika semua hasil sesuai harapan**. Jika ada langkah yang gagal, hentikan rekaman, catat pesan error yang muncul, lalu kirimkan untuk Tahap 8 (debugging dan uji ulang).
- Jangan membaca teks di dalam `[tanda kurung siku]`.
- Beri jeda 1–2 detik setelah setiap hasil muncul agar jelas di rekaman.
