# Laporan Update Terakhir — Listify

Kelompok 4 — Teknik Informatika, UIN Alauddin Makassar.
Anggota: AZISAH (60200125007), MUH. ILHAM AR. (60200125113), ALIF PUTRA PRATAMA (60200125045).

## A. Target yang diselesaikan

1. Filter tugas berdasarkan mata kuliah, status, atau tenggat — **Selesai**.
2. Pengurutan berdasarkan tenggat — **Selesai**.
3. Penyempurnaan dashboard, tambah/edit/hapus, dan status pengerjaan — **Selesai**.
4. Pengujian awal prototipe oleh anggota kelompok — `[isi setelah uji coba: Selesai / Tertunda]`.

## B. Hasil pengerjaan

| Fitur | Status | Bukti |
|---|---|---|
| Dashboard dan ringkasan jumlah per status | Selesai | [dashboard-desktop](bukti/dashboard-desktop.png) |
| Tambah, edit, hapus tugas | Selesai | [form-edit](bukti/form-edit.png), [tombol hapus](bukti/dashboard-desktop.png) |
| Ubah status (3 pilihan) | Selesai | [filter-status](bukti/filter-status.png) |
| Filter mata kuliah, status, dan tenggat | Selesai | [filter-preset](bukti/filter-preset.png) |
| Urutan terdekat / terjauh | Selesai | [urutan terdekat](bukti/filter-preset.png) |
| Tampilan ponsel | Selesai | [dashboard-mobile](bukti/dashboard-mobile.png) |

Screenshot diambil dari `http://localhost/listify/` dengan empat tugas contoh. Tampilan ponsel diuji pada lebar 512 px (batas minimum Chrome headless).

## C. Kendala dan solusi

- Filter yang digabung dulu sering kosong. Sekarang preset "Terlambat" + status "Selesai" dilepas otomatis, dan rentang tanggal terbalik dicek juga di server.
- Format tanggal dulu belum seragam. Sekarang disimpan `YYYY-MM-DD`, ditampilkan `dd MMM yyyy`, dan urutan memakai tanggal dari database.
- Survei dan observasi: `[isi dengan data yang benar-benar terkumpul; jangan diisi angka rekaan]`.

## D. Penutup

Prototipe siap dikumpulkan. Yang tersisa: uji coba oleh anggota kelompok dan pengisian bukti di tabel atas.
