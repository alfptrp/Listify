# Listify

Aplikasi web sederhana untuk mencatat dan mengelola tugas kuliah mahasiswa. Tugas dimasukkan manual lewat form, disimpan di database, lalu ditampilkan pada dashboard. Listify adalah alat bantu pribadi dan **bukan pengganti LMS kampus**.

Dibuat untuk proyek Pemrograman Berorientasi Objek — Kelompok 4 (Teknik Informatika, UIN Alauddin Makassar).

## Fitur

- Dashboard: daftar tugas, mata kuliah, tenggat, dan status.
- Tambah, edit, dan hapus tugas.
- Status pengerjaan: Belum Dikerjakan, Sedang Dikerjakan, Selesai.
- Filter berdasarkan mata kuliah dan status.
- Pengurutan berdasarkan tenggat (terdekat/terjauh).
- Tampilan responsif untuk desktop dan ponsel.

## Teknologi

HTML, CSS, sedikit JavaScript, PHP 8.2, dan MySQL/MariaDB. Tidak memakai framework atau Composer.

## Cara menjalankan

1. Pastikan XAMPP terpasang, lalu jalankan **Apache** dan **MySQL** lewat XAMPP Control Panel.
2. Salin folder `listify` ke `D:\xampp\htdocs\`.
3. Buat database lewat phpMyAdmin: buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu unggah `schema.sql`.  
   Cara lain: `mysql -u root < schema.sql`.
4. Buka di browser: `http://localhost/listify/`.

Koneksi database ada di `config.php`. Pengaturan default XAMPP: user `root`, password kosong, database `listify`.

## Struktur file

| File | Fungsi |
|---|---|
| `config.php` | Koneksi PDO ke database |
| `schema.sql` | Pembuatan database dan tabel `tasks` |
| `index.php` | Dashboard, form, filter, dan urutan |
| `proses.php` | Aksi tambah, edit, hapus, ubah status |
| `style.css` | Tampilan responsif |
| `script.js` | Konfirmasi hapus dan validasi form |

## Catatan

Proyek ini sengaja dibuat sederhana dengan PHP prosedural agar alur kodenya mudah diikuti. Tidak ada login karena aplikasi ditujukan sebagai alat bantu pribadi. Integrasi dengan WhatsApp, Telegram, email, LMS, nilai/KRS, kalender kompleks, dan AI berada di luar ruang lingkup.
