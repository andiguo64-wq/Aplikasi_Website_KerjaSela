# Panduan Pengguna KerjaSela

---

## A. Panduan Mahasiswa

1. **Mendaftar & Masuk**
   - Klik **Daftar** di navbar atau buka `/register/student`, isi nama, email, universitas, program studi, semester, dan kata sandi (minimal 8 karakter).
2. **Melengkapi Profil, Jadwal & CV**
   - Buka menu **Profil & Jadwal CV** di sidebar dashboard.
   - Pilih ketersediaan jadwal (misal `Shift Sore`, `Akhir Pekan`, `Fleksibel`), isi keterampilan dipisah koma (misal `PHP, Canva, Excel`), pilih kategori minat, dan unggah CV berformat **PDF** (maksimal 2 MB).
   - Klik **Simpan Perubahan Profil** untuk mengaktifkan skor rekomendasi di Dashboard.
3. **Mencari & Menyimpan Lowongan**
   - Buka **Cari Lowongan**, gunakan filter kata kunci, lokasi, tipe, jadwal, atau gaji minimal.
   - Klik ikon bookmark untuk menyimpan lowongan ke menu **Lowongan Disimpan**.
4. **Melamar Pekerjaan**
   - Buka halaman detail lowongan, baca jadwal dan persyaratannya, tulis surat pengantar singkat pada formulir lamaran, lalu klik **Kirim Lamaran Sekarang**.
   - Pantau progres seleksi di menu **Riwayat Lamaran** dan notifikasi di ikon lonceng.

---

## B. Panduan Perusahaan / UMKM

1. **Registrasi & Profil Usaha**
   - Daftar melalui `/register/company`.
   - Lengkapi bidang industri, skala tim, alamat, kontak, deskripsi, dan unggah logo usaha di menu **Profil & Verifikasi**.
2. **Mengajukan Verifikasi**
   - Pada bagian kanan halaman **Profil & Verifikasi**, isi keterangan legalitas atau tautan resmi usaha Anda lalu klik **Ajukan Verifikasi Perusahaan**.
   - Setelah disetujui Admin, lencana **Terverifikasi** tampil di setiap lowongan Anda.
3. **Memasang & Mengelola Lowongan**
   - Buka **Pasang Lowongan**, lengkapi judul, kategori, jenis kerja, hari & shift kerja, ringkasan jadwal, estimasi jam/minggu, kisaran gaji, deskripsi, tanggung jawab, persyaratan, dan batas waktu.
   - Gunakan menu **Kelola Lowongan** untuk mengedit, menutup sementara, mengaktifkan kembali, atau menghapus lowongan.
4. **Menyeleksi Pelamar**
   - Buka **Daftar Pelamar**, saring berdasarkan lowongan atau status.
   - Klik **Detail & CV** untuk membaca surat pengantar dan membuka file CV PDF pelamar secara aman.
   - Ubah status menjadi `Reviewed`, `Accepted`, atau `Rejected` beserta catatan untuk pelamar.

---

## C. Panduan Administrator

1. **Akses Akun Admin**
   - Pastikan akun Admin sudah dibuat melalui `php database/create_admin.php`.
   - Masuk melalui `/login` menggunakan email dan kata sandi Admin.
2. **Meninjau Verifikasi Perusahaan**
   - Buka **Verifikasi Perusahaan**, pilih tab **Menunggu Verifikasi**, periksa keterangan legalitas, lalu ubah status menjadi **Setujui (Verified)** atau **Tolak**.
3. **Moderasi Pengguna & Lowongan**
   - Di menu **Pengguna & Akun**, admin dapat menonaktifkan akun yang melanggar aturan platform (akses login langsung diblokir).
   - Di menu **Kelola Lowongan**, admin dapat menonaktifkan (`Suspended`) lowongan bermasalah.
4. **Kategori, Notifikasi & Audit Log**
   - Kelola kategori di menu **Kategori Kerja**.
   - Kirim pengumuman massal melalui **Kirim Notifikasi**.
   - Periksa seluruh jejak aktivitas penting di menu **Audit Log Aktivitas**.
