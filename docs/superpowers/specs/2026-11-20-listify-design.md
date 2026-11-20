# Desain: Listify — Pengelola Tugas Kuliah Mahasiswa

Tanggal: 2026-11-20

## Intent & why

Listify adalah prototipe alat bantu **pribadi** mahasiswa untuk mencatat dan mengelola tugas kuliah dalam satu tempat. Tugas dimasukkan manual lewat form sederhana, disimpan di database, lalu ditampilkan di dashboard. Tidak menggantikan LMS resmi kampus.

Program dibuat **masuk akal untuk mahasiswa semester 3**: PHP prosedural, alur kode dibaca dari atas ke bawah, tiap file punya satu tugas jelas, tanpa framework/Composer/ORM. Teknologi dan fitur tetap mengikuti logbook Kelompok 4.

## Goals

- Dashboard terpusat berisi daftar tugas, mata kuliah, tenggat, dan status.
- Tambah, edit, hapus tugas lewat form sederhana.
- Status pengerjaan: `Belum Dikerjakan`, `Sedang Dikerjakan`, `Selesai`.
- Filter berdasarkan mata kuliah/status dan urut berdasarkan tenggat (rencana sprint berikutnya di logbook, dikerjakan sekalian karena kecil).
- Tampilan responsif dengan HTML, CSS, dan sedikit JavaScript.

## Kesesuaian dengan logbook

| Item di logbook | Padanan di program |
|---|---|
| Arsitektur web HTML, CSS, JS, PHP, MySQL/MariaDB | `index.php`, `style.css`, `script.js`, `config.php`, `schema.sql` |
| Dashboard: daftar tugas, mata kuliah, tenggat, status | Tabel di `index.php` + ringkasan jumlah tugas |
| Tambah, edit, hapus tugas | Form di `index.php`, aksi di `proses.php` |
| Status pengerjaan (3 pilihan) | Kolom `status` + tombol ubah status |
| Filter tugas, urut berdasarkan tenggat (target minggu depan) | Dropdown filter dan urutan di `index.php`, diproses di query SQL |
| Out of Scope (WA/Telegram/email/LMS, nilai/KRS, AI, dll.) | Tidak dibuat sama sekali |
| Survei & observasi | Bukan bagian program; hanya rencana pengujian, tidak diimplementasi |

## Non-goals / anti-goals

- Integrasi otomatis dengan WhatsApp, Telegram, email, atau LMS; pengambilan/pengumpulan tugas otomatis.
- Nilai, KRS, pembayaran, administrasi kampus, kalender kompleks, AI.
- Login/multi-user (alat pribadi, tidak ada akun di logbook).
- Framework, Composer, ORM, router, CSRF token — sengaja tidak dipakai agar kode tetap pendek dan bisa dijelaskan mahasiswa semester 3.

## Constraints

- Lingkungan: XAMPP `D:\xampp` — Apache, PHP 8.2.12, MySQL. MySQL harus berjalan lewat XAMPP Control Panel sebelum aplikasi dipakai.
- Koneksi DB: user `root`, password kosong (default XAMPP), ditaruh di `config.php`.
- Proyek di `D:\xampp\htdocs\listify`, akses `http://localhost/listify/`.
- Bahasa antarmuka: Indonesia.

## Approaches

1. **PHP native + MySQL (dipilih)** — persis sesuai logbook, tanpa dependency, langsung jalan di XAMPP.
2. PHP + framework — butuh Composer dan struktur besar; berlebihan untuk tugas semester 3.
3. HTML/JS + localStorage — melanggar syarat PHP/MySQL di logbook.

## Keputusan desain

Enam file kecil, masing-masing punya peran jelas:

- `config.php` — pengaturan dan koneksi PDO (pendek).
- `schema.sql` — `CREATE DATABASE listify` + tabel `tasks`.
- `index.php` — tampilan: form, ringkasan, daftar tugas, filter, urutan.
- `proses.php` — menangani tambah/edit/hapus/ubah status, lalu redirect kembali (alur POST–Redirect–GET agar refresh tidak mengirim ulang data).
- `style.css` — tampilan responsif sederhana.
- `script.js` — konfirmasi hapus dan validasi form ringan (pemakaian JavaScript sesuai logbook).

Tabel `tasks`: `id`, `judul`, `mata_kuliah`, `tenggat` (date), `status` (3 pilihan), `created_at`.

Kode PHP prosedural, prepared statement PDO, `htmlspecialchars` saat menampilkan data, validasi field wajib. Komentar singkat bahasa Indonesia hanya di bagian yang perlu dijelaskan.

## Yang tersisa untuk builder

- Buat 6 file di atas dan jalankan `schema.sql` (MySQL harus berjalan).
- Cek `php -l` untuk `config.php`, `index.php`, `proses.php`.
- Cek fungsi CRUD lewat perintah CLI sementara (tanpa menyimpan file test).
- Buka `http://localhost/listify/` di browser untuk memastikan tampilan desktop dan ponsel.
