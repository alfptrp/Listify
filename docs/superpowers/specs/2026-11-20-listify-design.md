# Desain: Listify — Pengelola Tugas Kuliah Mahasiswa

Tanggal: 2026-11-20 (diperbarui setelah refactor OOP)

## Intent & why

Listify adalah prototipe alat bantu **pribadi** mahasiswa untuk mencatat dan mengelola tugas kuliah dalam satu tempat. Tugas dimasukkan manual lewat form sederhana, disimpan di database, lalu ditampilkan di dashboard. Tidak menggantikan LMS resmi kampus.

Program dibuat **masuk akal untuk mahasiswa semester 3**: PHP OOP sederhana, tiap class dan file punya satu tugas jelas, tanpa framework/Composer/ORM. Teknologi dan fitur tetap mengikuti logbook Kelompok 4.

## Goals

- Dashboard terpusat berisi daftar tugas, mata kuliah, tenggat, dan status.
- Tambah, edit, hapus tugas lewat form sederhana.
- Status pengerjaan: `Belum Dikerjakan`, `Sedang Dikerjakan`, `Selesai`.
- Filter berdasarkan mata kuliah, status, dan tenggat (preset atau rentang tanggal), serta urutan berdasarkan tenggat — sesuai target sprint di logbook, sudah terimplementasi.
- Tampilan responsif dengan HTML, CSS, dan sedikit JavaScript.

## Kesesuaian dengan logbook

| Item di logbook | Padanan di program |
|---|---|
| Arsitektur web HTML, CSS, JS, PHP, MySQL/MariaDB | `index.php`, `style.css`, `script.js`, `classes/`, `config/`, `schema.sql` |
| Dashboard: daftar tugas, mata kuliah, tenggat, status | Tabel di `index.php` + ringkasan jumlah tugas |
| Tambah, edit, hapus tugas | Form di `index.php`, aksi di `proses.php` lewat `TaskRepository` |
| Status pengerjaan (3 pilihan) | `Task::STATUS` + tombol ubah status |
| Filter tugas, urut berdasarkan tenggat | Filter di query SQL, urutan lewat `SortingStrategyInterface` |
| Out of Scope (WA/Telegram/email/LMS, nilai/KRS, AI, dll.) | Tidak dibuat sama sekali |
| Survei & observasi | Bukan bagian program; hanya rencana pengujian, tidak diimplementasi |

## Non-goals / anti-goals

- Integrasi otomatis dengan WhatsApp, Telegram, email, atau LMS; pengambilan/pengumpulan tugas otomatis.
- Nilai, KRS, pembayaran, administrasi kampus, kalender kompleks, AI.
- Login/multi-user (alat pribadi, tidak ada akun di logbook).
- Framework, Composer, ORM, router, CSRF token — sengaja tidak dipakai agar kode tetap pendek dan bisa dijelaskan mahasiswa semester 3.

## Constraints

- Lingkungan: XAMPP `D:\xampp` — Apache, PHP 8.2.12, MySQL. MySQL harus berjalan sebelum aplikasi dipakai.
- Koneksi DB: user `root`, password kosong (default XAMPP), ditaruh di `config/database.php`.
- Proyek di `D:\xampp\htdocs\listify`, akses `http://localhost/listify/`.
- Bahasa antarmuka: Indonesia.

## Approaches

1. **PHP native + MySQL, OOP sederhana (dipilih)** — sesuai logbook, tanpa dependency, langsung jalan di XAMPP.
2. PHP + framework — butuh Composer dan struktur besar; berlebihan untuk tugas semester 3.
3. HTML/JS + localStorage — melanggar syarat PHP/MySQL di logbook.

## Keputusan desain

Halaman tetap dua (`index.php` dan `proses.php`), tetapi logika dibagi ke class kecil:

- `config/database.php` — pengaturan koneksi; `config/bootstrap.php` — merakit object.
- `classes/Database.php` — koneksi PDO.
- `classes/Task.php` — data tugas + validasi.
- `classes/BaseRepository.php` + `TaskRepository.php` — koneksi bersama (abstract) dan semua SQL `tasks`.
- `classes/SortingStrategyInterface.php` + `TenggatTerdekat.php` + `TenggatTerjauh.php` — dua cara urut dengan kontrak sama.
- `schema.sql` — `CREATE DATABASE listify` + tabel `tasks`.
- `style.css`, `script.js` — tampilan responsif dan validasi ringan di browser.

Tabel `tasks`: `id`, `judul`, `mata_kuliah`, `tenggat` (date), `status` (3 pilihan), `created_at`.

Prepared statement, `htmlspecialchars`, validasi field wajib, dan validasi tanggal dengan `checkdate()`.

## Yang tersisa untuk builder

- Jalankan `schema.sql` (MySQL harus berjalan).
- Cek `php -l` untuk semua file PHP.
- Uji CRUD, filter, urutan, dan ringkasan lewat browser.
- Buka `http://localhost/listify/` untuk memastikan tampilan desktop dan ponsel.
