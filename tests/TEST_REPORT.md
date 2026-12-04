# Laporan Pengujian & Test Plan KerjaSela

**Tanggal Pengujian**: 2026-12-04  
**Lingkungan Uji**: Windows, PHP 8.2.12 CLI & PHP Built-in Web Server (`c:\laragon\www\kerjasela`)

---

## 1. Cakupan Test Plan (20 Poin Inti)

| No | Skenario Uji | Mekanisme Pengujian |
|---|---|---|
| 1 | Koneksi database PDO & struktur 11 tabel | `tests/integration_test.php` & verifikasi `database/database.sql` |
| 2 | Registrasi mahasiswa & password hashing | `tests/unit_test.php` & `tests/integration_test.php` |
| 3 | Registrasi perusahaan | `tests/integration_test.php` & HTTP `/register/company` |
| 4 | Login & regenerasi sesi | `tests/unit_test.php`, `tests/integration_test.php`, HTTP `/login` |
| 5 | Logout & penghancuran sesi | `AuthController::logout` + audit log |
| 6 | Hak akses berbasis role (Middleware) | `StudentMiddleware`, `CompanyMiddleware`, `AdminMiddleware` |
| 7 | Profil pengguna (mahasiswa & perusahaan) | `tests/integration_test.php` |
| 8 | Pencarian lowongan | `tests/integration_test.php` (`Job::searchPublic`) |
| 9 | Multi-filter lowongan | `tests/integration_test.php` (`Job::searchPublic`) |
| 10 | Detail lowongan | `JobController::show` & `Job::findDetailById` |
| 11 | CRUD lowongan perusahaan | `tests/integration_test.php` |
| 12 | Simpan & hapus favorit lowongan | `tests/integration_test.php` (`SavedJob::toggle`) |
| 13 | Validasi & keamanan upload CV PDF | `tests/unit_test.php` (`Uploader::uploadCv`) & `.htaccess` |
| 14 | Pengiriman lamaran | `tests/integration_test.php` |
| 15 | Pencegahan lamaran ganda | `tests/integration_test.php` (DB `UNIQUE` constraint) |
| 16 | Perubahan status lamaran | `tests/integration_test.php` (validasi kepemilikan perusahaan) |
| 17 | Notifikasi pengguna | `tests/integration_test.php` (`Notification`) |
| 18 | Verifikasi perusahaan oleh Admin | `tests/integration_test.php` |
| 19 | Dashboard & statistik dari database | `tests/integration_test.php` |
| 20 | Keamanan (CSRF, XSS, proteksi file, no dev path) | `tests/security_scan.php`, `tests/unit_test.php`, HTTP `419` check |

---

## 2. Hasil Eksekusi Pengujian Aktual pada Sesi Ini

### A. Pemeriksaan Kebutuhan Sistem (`php tests/check_requirements.php`)
- **Hasil**: **LULUS** (`Status Keseluruhan: SIAP DIGUNAKAN`)
- PHP `8.2.12` (>= 8.1) terpenuhi.
- Ekstensi `pdo`, `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `json` seluruhnya aktif (`OK`).
- Izin tulis direktori `storage/logs`, `public/uploads/cvs`, `public/uploads/logos` seluruhnya terverifikasi (`WRITABLE`).
- *Catatan temuan & perbaikan*: Pada Windows, `is_writable()` PHP pada direktori mengembalikan `false` akibat atribut folder Windows meskipun direktori dapat ditulisi. `SystemCheck::isDirWritable()` telah diperbaiki dengan probe tulis aman dan kini terverifikasi `WRITABLE`.

### B. Pemeriksaan Sintaks PHP (`php tests/lint_all.php`)
- **Hasil**: **LULUS**
- Total file PHP diperiksa: **81 file**
- Error sintaks ditemukan: **0**

### C. Unit & Service Tests (`php tests/unit_test.php`)
- **Hasil**: **8 / 8 LULUS**
  1. Password hashing & verify (`PASSWORD_DEFAULT`) — PASS
  2. CSRF token generation & verification (`hash_equals`) — PASS
  3. XSS escaping helper `e()` — PASS
  4. Server-side `Validator` (7 aturan validasi gagal terdeteksi) — PASS
  5. `RecommendationService` rule-based scoring & reasons — PASS
  6. `Uploader` menolak file non-uploaded / non-PDF — PASS
  7. Formatting helpers (`format_rupiah`, `job_type_label`, `ks_initials`) — PASS
  8. Kelengkapan 11 tabel di `database/database.sql` & label `[DEMO]` di `database/seed.sql` — PASS

### D. Pemindaian Keamanan Statis (`php tests/security_scan.php`)
- **Hasil**: **LULUS (0 temuan masalah)**
- Form `POST` diperiksa di seluruh view: **27 form**, seluruhnya menyertakan `csrf_field()`.
- File proteksi `.htaccess` diperiksa: **5 file** (`.htaccess` root, `public/.htaccess`, `public/uploads/cvs/.htaccess`, `public/uploads/logos/.htaccess`, `storage/.htaccess`).
- Pengecekan absolute path lokal developer di `app/`, `config/`, `public/`, `routes/`: **0 temuan**.

### E. Pengujian HTTP Smoke Test (`php -S 127.0.0.1:8765 -t public`)
- **Hasil**: **LULUS**
  - `GET /login` -> `200`
  - `GET /register/student` -> `200`
  - `GET /register/company` -> `200`
  - `GET /about` -> `200`
  - `GET /assets/css/app.css` -> `200`
  - `GET /assets/js/app.js` -> `200`
  - `GET /assets/images/logo-kerjasela.svg` -> `200`
  - `GET /not-found-page` -> `404`
  - `POST /login` (tanpa CSRF token) -> `419`

### F. Catatan Pengujian Integrasi MySQL (`tests/integration_test.php`)
- Pada lingkungan eksekusi saat pengujian ini dibuat, layanan daemon MySQL (`mysqld.exe` port `3306`) belum dijalankan di mesin lokal sehingga suite transaksi MySQL langsung (`tests/integration_test.php`) belum dieksekusi terhadap instance MySQL aktif.
- Setelah Laragon/XAMPP MySQL dijalankan dan `database/database.sql` diimpor, jalankan perintah berikut untuk mengeksekusi seluruh 17 skenario transaksi MySQL secara otomatis (menggunakan `rollback` sehingga database tetap bersih):
  ```bash
  php tests/integration_test.php
  ```
