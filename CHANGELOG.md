# Changelog — KerjaSela

Semua perubahan penting pada proyek **KerjaSela** didokumentasikan pada file ini.

## [1.0.0] - 2026-12-04
### Ditambahkan
- Arsitektur MVC PHP Native 8.1+ dengan front controller `public/index.php` dan dukungan relative URL untuk Laragon, XAMPP, serta shared hosting.
- Sistem keamanan lengkap: `password_hash`/`password_verify`, PDO prepared statements, proteksi CSRF di seluruh form POST, output escaping XSS, regenerasi ID sesi saat login/registrasi, kontrol akses berbasis role, proteksi upload PDF/gambar, serta audit log aktivitas.
- Skema database `kerjasela_db` (11 tabel relasional) beserta seed data `[DEMO]` dan skrip CLI `database/create_admin.php`.
- Halaman publik lengkap: Landing Page, Pencarian & Multi-Filter Lowongan dengan pagination, Detail Lowongan, Tentang Kami, serta halaman autentikasi (Login, Registrasi Mahasiswa, Registrasi Perusahaan, Lupa/Reset Kata Sandi).
- Fitur Mahasiswa: Profil akademik, pengaturan jadwal tersedia & preferensi minat, upload CV PDF aman, simpan/hapus lowongan favorit, kirim lamaran dengan pencegahan lamaran ganda, riwayat status lamaran, dan dashboard dengan rekomendasi berbasis aturan.
- Fitur Perusahaan/UMKM: Profil usaha & upload logo, pengajuan verifikasi, CRUD lowongan lengkap dengan jadwal kerja, daftar & detail pelamar, unduh CV aman, pembaruan status lamaran + catatan, serta dashboard statistik `Chart.js`.
- Fitur Administrator: Dashboard statistik platform & grafik `Chart.js`, verifikasi perusahaan, pengelolaan akun (aktifkan/nonaktifkan), moderasi lowongan, pemantauan lamaran, CRUD kategori, broadcast notifikasi, dan viewer audit log.
- Paket dokumentasi komersial lengkap di folder `docs/` serta skrip pengujian di folder `tests/`.
