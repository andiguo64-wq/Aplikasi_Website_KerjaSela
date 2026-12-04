# KerjaSela — Temukan Kerja, Sesuai Jadwalmu

**KerjaSela** adalah aplikasi web portal lowongan kerja **part-time, magang, dan freelance** yang dirancang khusus untuk menghubungkan mahasiswa dengan perusahaan serta UMKM secara transparan berdasarkan kesesuaian jadwal kuliah.

Dibangun menggunakan **PHP Native 8.1+**, **MySQL 8+ / MariaDB**, **PDO Prepared Statements**, **Bootstrap 5**, **Bootstrap Icons**, dan **Chart.js** dengan arsitektur MVC tanpa ketergantungan build tool frontend maupun framework eksternal yang berat—kompatibel penuh dengan **Laragon**, **XAMPP**, dan **Shared Hosting / VPS**.

---

## Ringkasan Fitur Utama

- **Tiga Role Terisolasi**: Mahasiswa, Perusahaan/UMKM, dan Administrator.
- **Pencarian & Multi-Filter Lowongan**: Kata kunci, lokasi, kategori, jenis pekerjaan (`part-time`, `internship`, `freelance`), jadwal kerja/shift, kisaran gaji, pagination, active filter chips, dan empty state.
- **Rekomendasi Berbasis Aturan (Rule-Based Matching)**: Memberikan skor kecocokan (0–100%) beserta alasan yang jelas berdasarkan kategori minat, keterampilan, jadwal tersedia, lokasi/remote, dan tipe pekerjaan.
- **Manajemen CV & Lamaran Aman**: Upload CV khusus PDF (validasi MIME + header `%PDF-` + nama file acak + direktori terproteksi `.htaccess`), pencegahan lamaran ganda (DB unique constraint + validasi server), dan akses CV terbatas hanya untuk pemilik & perusahaan tujuan.
- **Verifikasi Perusahaan & Audit Log**: Pengajuan verifikasi perusahaan, persetujuan/penolakan oleh Admin, notifikasi otomatis, serta pencatatan tindakan penting ke tabel `audit_logs`.
- **Dashboard Analitik Berbasis Database**: Tiga layout dashboard berbeda untuk Mahasiswa, Perusahaan, dan Admin dengan statistik real-time dan grafik `Chart.js`.
- **Konfigurasi Komersial Fleksibel**: Nama aplikasi, tagline, logo, palet warna, kontak, batas upload, dan konfigurasi database terpusat di `config/` tanpa mengubah source code inti.

---

## Persyaratan Sistem

- **PHP** >= 8.1 (`pdo`, `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `json`)
- **Database**: MySQL 8.0+ atau MariaDB 10.4+
- **Web Server**: Apache (`mod_rewrite` aktif) pada Laragon, XAMPP, atau Hosting PHP

Periksa kesiapan server Anda kapan saja dengan menjalankan:
```bash
php tests/check_requirements.php
```

---

## Instalasi Cepat (Quick Start)

1. Letakkan folder `kerjasela` di root web server (`C:\laragon\www\kerjasela` atau `C:\xampp\htdocs\kerjasela`).
2. Salin `.env.example` menjadi `.env` (atau `config/config.example.php` menjadi `config/local.php`) dan sesuaikan konfigurasi database Anda.
3. Impor `database/database.sql` ke MySQL/MariaDB untuk membuat `kerjasela_db` dan tabel-tabelnya.
4. *(Opsional untuk evaluasi)* Impor `database/seed.sql` untuk mengisi data **DEMO** (mahasiswa, perusahaan, lowongan contoh).
5. Buat akun Administrator secara aman melalui CLI:
   ```bash
   php database/create_admin.php
   ```
6. Akses aplikasi di browser:
   - Laragon Virtual Host: `http://kerjasela.test` (arahkan document root ke folder `public/`)
   - Laragon / XAMPP Path: `http://localhost/kerjasela/public` atau `http://localhost/kerjasela`

### Akun DEMO (Hanya jika mengimpor `database/seed.sql`)

> **Peringatan**: Data pada `seed.sql` adalah data demo untuk pengujian lokal. Jangan gunakan di server produksi.

| Role | Email | Kata Sandi Demo |
|---|---|---|
| Mahasiswa (Demo) | `mahasiswa.demo@kerjasela.local` | `DemoStudent#2026` |
| Perusahaan (Demo) | `hr.studio@kerjasela.local` | `DemoCompany#2026` |
| Admin | *Dibuat manual via `create_admin.php`* | *Sesuai input saat instalasi* |

---

## Struktur Proyek

```text
kerjasela/
├── app/
│   ├── controllers/    # Auth, Home, Job, Student, Company, Admin, Notification
│   ├── core/           # Router, Database, Security, Validator, Uploader, Mailer, SystemCheck
│   ├── middleware/     # Auth, Guest, Student, Company, Admin
│   ├── models/         # User, StudentProfile, CompanyProfile, Category, Job, Application, SavedJob, Notification, PasswordReset, AuditLog
│   ├── services/       # RecommendationService (rule-based matching)
│   └── views/          # Layouts, partials, public, auth, student, company, admin, errors
├── config/             # app.php, branding.php, database.php, env.php, config.example.php
├── database/           # database.sql, seed.sql, create_admin.php
├── docs/               # Panduan instalasi, konfigurasi, database, fitur, dan pengguna
├── public/             # Document root (index.php, assets/, uploads/)
├── routes/             # web.php
├── storage/logs/       # Log error aplikasi
└── tests/              # check_requirements.php, lint_all.php, unit_test.php, security_scan.php, integration_test.php, TEST_REPORT.md
```

---

## Dokumentasi Lengkap

- [Panduan Instalasi (Laragon, XAMPP, Hosting, Backup & Update)](docs/INSTALLATION.md)
- [Panduan Konfigurasi & Kustomisasi Branding](docs/CONFIGURATION.md)
- [Dokumentasi Skema Database](docs/DATABASE.md)
- [Daftar Fitur Lengkap](docs/FEATURES.md)
- [Panduan Pengguna (Mahasiswa, Perusahaan, Admin)](docs/USER_GUIDE.md)
- [Laporan Pengujian & Test Plan](tests/TEST_REPORT.md)
- [Riwayat Perubahan](CHANGELOG.md)

---

## Lisensi

Dirilis di bawah lisensi MIT. Lihat file [LICENSE](LICENSE).
