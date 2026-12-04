# Daftar Fitur Lengkap KerjaSela

## 1. Halaman Publik
- Landing page responsif dengan headline utama, search bar cepat, kategori populer, lowongan terbaru dari database, cara kerja, keunggulan platform, dan ajakan mitra perusahaan/UMKM.
- Halaman **Cari Lowongan** dengan pencarian kata kunci serta multi-filter (lokasi, kategori, jenis pekerjaan, jadwal/shift, kisaran gaji), tampilan filter aktif, tombol bersihkan filter, pagination, dan empty state informatif.
- Halaman **Detail Lowongan** lengkap dengan profil perusahaan, lencana verifikasi, rincian jadwal & kompensasi, skor kecocokan (untuk mahasiswa login), tombol simpan lowongan, dan form lamaran CV PDF.
- Halaman **Tentang Kami** dan halaman **Autentikasi** (Login, Registrasi Mahasiswa, Registrasi Perusahaan, Lupa & Reset Kata Sandi).

## 2. Fitur Mahasiswa
- Registrasi, login aman (`session_regenerate_id`), dan logout.
- Kelola profil akademik (universitas, program studi, semester), kota domisili, keterampilan, dan jadwal kuliah tersedia.
- Unggah & pratinjau CV PDF secara aman (maksimal 2 MB, validasi MIME & header PDF).
- Simpan & hapus lowongan favorit.
- Lamar pekerjaan (validasi kepemilikan, otomatis menggunakan CV profil atau unggah baru, pencegahan lamaran ganda).
- Pantau riwayat & status lamaran (`Pending`, `Reviewed`, `Accepted`, `Rejected`) tanpa kemampuan mengubah status sendiri.
- Dashboard mahasiswa dengan ringkasan KPI, daftar rekomendasi pekerjaan berbasis aturan + alasan kecocokan, dan riwayat lamaran terbaru.

## 3. Fitur Perusahaan / UMKM
- Registrasi dan pengelolaan profil perusahaan lengkap beserta upload logo (PNG/JPG/WEBP).
- Pengajuan verifikasi perusahaan kepada Administrator.
- CRUD lowongan pekerjaan (tambah, edit, hapus, aktifkan/tutup lowongan) dengan rincian jadwal kerja yang jelas.
- Daftar & filter pelamar per lowongan dan status.
- Halaman detail pelamar beserta akses unduh/pratinjau CV PDF yang divalidasi kepemilikannya.
- Pembaruan status lamaran + catatan kandidat yang otomatis mengirim notifikasi ke mahasiswa.
- Dashboard perusahaan dengan KPI rekrutmen dan grafik `Chart.js` dari database.

## 4. Fitur Administrator
- Dashboard admin dengan statistik total mahasiswa, perusahaan, lowongan, lamaran, antrean verifikasi, grafik `Chart.js`, serta log aktivitas terbaru.
- Verifikasi pengajuan perusahaan (Setujui / Tolak + catatan).
- Pengelolaan pengguna (cari, filter role/status, aktifkan/nonaktifkan akun).
- Moderasi lowongan (nonaktifkan lowongan yang melanggar aturan).
- Pemantauan seluruh lamaran platform.
- CRUD kategori pekerjaan.
- Pengiriman notifikasi pengumuman terarah (semua pengguna, mahasiswa, atau perusahaan).
- Viewer **Audit Log** untuk seluruh tindakan penting.

## 5. Keamanan Aplikasi
- Password hashing (`password_hash` / `password_verify`).
- 100% query database menggunakan PDO prepared statements.
- CSRF token verification pada seluruh rute `POST`.
- Output escaping (`htmlspecialchars` via helper `e()`) untuk mencegah XSS.
- Validasi sisi server di setiap form (`Validator`).
- Proteksi folder `uploads/cvs/` via `.htaccess` sehingga CV tidak dapat diakses langsung lewat URL publik tanpa autentikasi & validasi kepemilikan.
- Error handling aman di lingkungan produksi (tidak menampilkan detail error database ke pengunjung).
