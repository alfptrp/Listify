# Listify

Listify merupakan aplikasi digital yang membantu mahasiswa mengelola tugas kuliah dengan mudah dan terstruktur. Aplikasi ini menyediakan fitur pencatatan tugas, pengaturan deadline, prioritas, pengingat, serta pemantauan progres pengerjaan agar mahasiswa lebih disiplin, produktif, dan tidak terlambat mengumpulkan tugas.

Aplikasi web sederhana untuk mencatat dan mengelola tugas kuliah mahasiswa. Tugas dimasukkan manual lewat form, disimpan di database, lalu ditampilkan pada dashboard. Listify adalah alat bantu **pribadi** dan **bukan pengganti LMS kampus**.

Dibuat untuk mata kuliah **Pemrograman Berorientasi Objek (PBO)** — Kelompok 4, Teknik Informatika, UIN Alauddin Makassar.

## 1. Tujuan proyek

Menjadi contoh aplikasi PHP yang benar-benar menerapkan konsep OOP, tetapi tetap mudah dibaca dan dijelaskan mahasiswa semester 3: tanpa framework, tanpa Composer, alur kode jelas dari atas ke bawah.

## 2. Fitur

- Dashboard: total tugas dan jumlah per status.
- Tambah, edit, dan hapus tugas.
- Status: `Belum Dikerjakan`, `Sedang Dikerjakan`, `Selesai`.
- Filter mata kuliah, status, dan tenggat (preset terlambat/hari ini/7 hari atau rentang tanggal), bisa dikombinasikan.
- Label tenggat: Terlambat, Hari ini, Segera — kecuali status `Selesai`.
- Urutan tenggat: terdekat dulu / terjauh dulu.
- Filter tetap terbawa saat edit, ubah status, hapus, dan setelah redirect.
- Tampilan responsif untuk desktop dan ponsel.
- Validasi server-side dan pesan sukses/gagal setelah setiap aksi.

## 3. Teknologi

PHP 8.2, MySQL/MariaDB, PDO, HTML, CSS, JavaScript. Tanpa framework dan Composer.

## 4. Struktur folder

```text
listify/
├── classes/
│   ├── autoload.php                  # autoload manual, tanpa Composer
│   ├── Database.php                  # koneksi PDO
│   ├── Task.php                      # entity + validasi tugas
│   ├── BaseRepository.php            # parent repository (inheritance)
│   ├── TaskRepository.php            # semua SQL tabel tasks
│   ├── SortingStrategyInterface.php  # kontrak urutan (polymorphism)
│   ├── TenggatTerdekat.php           # urutan ASC
│   └── TenggatTerjauh.php            # urutan DESC
├── config/
│   ├── database.php                  # pengaturan koneksi
│   └── bootstrap.php                 # merakit object yang dipakai halaman
├── docs/superpowers/                 # spec dan rencana pengembangan
├── index.php                         # dashboard + HTML
├── proses.php                        # handler POST + redirect
├── schema.sql
├── style.css
├── script.js
└── README.md
```

## 5. Cara menjalankan

1. Jalankan Apache dan MySQL lewat XAMPP (atau server PHP/MySQL lain).
2. Pastikan folder proyek ada di folder web root, misal `D:\xampp\htdocs\listify`.
3. Buat database dengan mengimpor `schema.sql` lewat phpMyAdmin, atau `mysql -u root < schema.sql`.
4. Sesuaikan kredensial di `config/database.php` bila perlu.
5. Buka `http://localhost/listify/`.

> Di mesin pengembangan saat ini Apache/MySQL dijalankan Laragon dan folder proyek dihubungkan lewat junction `C:\code\laragon\www\listify → D:\xampp\htdocs\listify`. Kode dan database tetap kompatibel dengan XAMPP.

## 6. Database

Tabel `tasks` (tidak berubah dari versi sebelumnya):

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT | primary key |
| `judul` | VARCHAR(255) | nama tugas |
| `mata_kuliah` | VARCHAR(100) | nama mata kuliah |
| `tenggat` | DATE | tanggal tenggat |
| `status` | ENUM(3 nilai) | default `Belum Dikerjakan` |
| `created_at` | TIMESTAMP | default `CURRENT_TIMESTAMP` |

`schema.sql` memakai `CREATE DATABASE IF NOT EXISTS` dan `CREATE TABLE IF NOT EXISTS`, aman dijalankan ulang.

## 7–10. Penerapan 4 pilar OOP

### Encapsulation — `classes/Task.php`, `classes/Database.php`

- `Task`: property `private int $id`, `$judul`, `$mataKuliah`, `$tenggat`, `$status`; diakses lewat `getId()`, `getJudul()`, dll. Aturan validasi ada di `isValid()` dan `tenggatValid()` — tidak bisa diubah sembarangan dari luar.
- `Database`: koneksi PDO disimpan di `private PDO $koneksi`, hanya keluar lewat `getKoneksi()`.
- **Alasan:** data tugas dan cara mengeceknya melekat pada objeknya sendiri, bukan tersebar di `index.php`/`proses.php`.

### Inheritance — `classes/BaseRepository.php` → `classes/TaskRepository.php`

- `BaseRepository` (abstract) menyimpan `protected PDO $koneksi` dan method `jalankan($sql, $parameter)` untuk prepared statement.
- `TaskRepository extends BaseRepository` mewarisi koneksi dan cara eksekusi; ia hanya menulis SQL spesifik tabel `tasks`.
- **Alasan:** menghindari pengulangan kode PDO. Repository lain di masa depan tinggal extends class yang sama. Ini bukan inheritance kosong — method `jalankan()` benar-benar dipakai setiap query.

### Polymorphism — `classes/SortingStrategyInterface.php`, `TenggatTerdekat.php`, `TenggatTerjauh.php`

- Kontrak `SortingStrategyInterface::urutkan(array $tugas): array` diimplementasikan dua class dengan perilaku berbeda.
- `index.php` memilih object: `new TenggatTerjauh()` bila `?urutan=desc`, else `new TenggatTerdekat()`, lalu memanggil `$strategi->urutkan($tugas)` tanpa peduli class-nya.
- **Alasan:** dua perilaku nyata (ASC/DESC) dipakai bergantian lewat satu kontrak yang sama — bukan contoh palsu.

### Abstraction — `classes/BaseRepository.php`

- `BaseRepository` adalah `abstract class`: ia menyimpan koneksi PDO dan method `jalankan()` untuk prepared statement, lalu `TaskRepository` tinggal memakainya.
- Halaman (`index.php`, `proses.php`) memanggil method seperti `findAll()` atau `create()`, tanpa perlu tahu SQL dan prepared statement di baliknya.
- **Alasan:** detail database disembunyikan di parent class. Cukup satu abstraction; tidak perlu interface terpisah karena sampai sekarang hanya ada satu repository.

## 11. Batasan proyek

- Tidak ada login, registrasi, atau multi-user.
- Tidak ada integrasi WA, Telegram, email, LMS, AI, pembayaran, KRS, atau sistem nilai.
- Tidak ada framework, Composer, API eksternal, dan test framework.
- CSRF token sengaja tidak dipakai agar kode tetap pendek; aplikasi ditujukan untuk pemakaian lokal/pribadi.
- Data ditampilkan tanpa paginasi karena jumlah tugas pribadi kecil.

## 12. Validasi dan keamanan

- Query memakai prepared statement di `BaseRepository::jalankan()`.
- Semua teks dari database dilewatkan `htmlspecialchars()` di `index.php`.
- Tanggal divalidasi dengan regex **dan** `checkdate()` di `Task::tenggatValid()` (menolak `2026-99-99`).
- Status dibatasi oleh `Task::STATUS`; aksi hanya `tambah|edit|status|hapus`; ID harus positif.
- Error PDO ditangkap dan tidak ditampilkan mentah ke pengguna.
- Operasi perubahan data hanya lewat POST; setelah itu redirect (POST–Redirect–GET).
