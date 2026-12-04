# Panduan Instalasi, Backup, Deployment & Update KerjaSela

Dokumen ini mencakup panduan instalasi terpisah untuk **Laragon**, **XAMPP**, dan **Hosting PHP**, serta prosedur **pembuatan Admin**, **Backup/Restore Database**, dan **Update Versi**.

---

## 1. Pemeriksaan Awal Kebutuhan PHP

Sebelum menjalankan aplikasi, pastikan ekstensi berikut aktif di `php.ini`:
- `pdo`
- `pdo_mysql`
- `mbstring`
- `fileinfo`
- `openssl`
- `json`

Verifikasi via terminal:
```bash
php tests/check_requirements.php
```

---

## 2. Instalasi di Laragon (Windows)

### Opsi A — Menggunakan Virtual Host Otomatis (`http://kerjasela.test`)
1. Salin folder `kerjasela` ke `C:\laragon\www\kerjasela`.
2. Di Laragon, klik **Start All** (Apache & MySQL).
3. Klik kanan ikon tray Laragon → **Apache** → **sites-enabled** → pilih konfigurasi `auto.kerjasela.test.conf` (atau buat VirtualHost) dan pastikan `DocumentRoot` mengarah ke `C:/laragon/www/kerjasela/public`.
4. Reload Apache di Laragon.
5. Buka HeidiSQL / phpMyAdmin, lalu jalankan file `database/database.sql`.
6. *(Opsional)* Jalankan `database/seed.sql` jika ingin data demo.
7. Salin `.env.example` menjadi `.env` (bawaan Laragon umumnya `DB_USER=root`, `DB_PASS=` kosong, `DB_PORT=3306`).
8. Jalankan pembuatan akun Admin melalui terminal Laragon:
   ```bash
   cd C:\laragon\www\kerjasela
   php database/create_admin.php
   ```
9. Buka browser ke `http://kerjasela.test`.

### Opsi B — Tanpa Mengubah DocumentRoot (`http://localhost/kerjasela/public`)
- Anda tetap dapat mengakses langsung melalui `http://localhost/kerjasela/public` atau `http://localhost/kerjasela`.
- URL aplikasi akan dideteksi otomatis oleh `ks_base_url()` tanpa mengubah file konfigurasi.

---

## 3. Instalasi di XAMPP (Windows / macOS / Linux)

1. Ekstrak folder `kerjasela` ke `C:\xampp\htdocs\kerjasela` (atau `/Applications/XAMPP/htdocs/kerjasela`).
2. Buka **XAMPP Control Panel** → klik **Start** pada **Apache** dan **MySQL**.
3. Pastikan modul Apache `mod_rewrite` aktif (buka `httpd.conf`, pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak diberi tanda `#` dan `AllowOverride All` aktif pada direktori `htdocs`).
4. Buka `http://localhost/phpmyadmin`.
5. Klik tab **Import** → pilih `database/database.sql` → klik **Go**.
6. *(Opsional)* Import `database/seed.sql` untuk data demo.
7. Salin `.env.example` menjadi `.env`, sesuaikan `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_NAME=kerjasela_db`, `DB_USER=root`, dan `DB_PASS=` (atau isi jika MySQL XAMPP Anda memakai password).
8. Buka terminal/CMD, masuk ke folder proyek, lalu buat akun Admin:
   ```bash
   cd C:\xampp\htdocs\kerjasela
   php database/create_admin.php
   ```
9. Akses aplikasi di `http://localhost/kerjasela/public` (atau `http://localhost/kerjasela`).

---

## 4. Deployment ke Hosting PHP (Shared Hosting / cPanel / VPS)

1. **Siapkan Database**: Buat database MySQL baru (misal `u12345_kerjasela`) beserta user database dengan hak penuh di cPanel / panel VPS.
2. **Upload File**: Upload seluruh isi folder `kerjasela` ke server (misal `/home/username/kerjasela`).
3. **Arahkan Document Root**:
   - **Cara Terbaik (Direkomendasikan)**: Arahkan domain/subdomain (`Addon Domain` / `Subdomain` / VirtualHost Nginx/Apache) agar **Document Root** menunjuk langsung ke folder `/home/username/kerjasela/public`.
   - Jika di shared hosting `public_html` tidak dapat diubah ke `public/`, letakkan folder internal (`app`, `config`, `database`, `routes`, `storage`) di luar `public_html`, lalu sesuaikan path `dirname(__DIR__)` pada `public/index.php`.
4. **Impor Skema Database**: Impor `database/database.sql` melalui phpMyAdmin hosting (jangan impor `seed.sql` pada server produksi!).
5. **Konfigurasi Produksi**:
   - Salin `config/config.example.php` menjadi `config/local.php` (atau `.env`).
   - Wajib atur:
     - `'env' => 'production'`
     - `'debug' => false`
     - Kredensial database produksi (`host`, `name`, `user`, `pass`)
     - `'url' => 'https://domainanda.com'`
6. **Buat Akun Admin Produksi**:
   Jalankan via SSH:
   ```bash
   php database/create_admin.php
   ```
   Gunakan kata sandi kuat minimal 12 karakter.
7. **Izin Direktori**: Pastikan direktori `storage/logs`, `public/uploads/cvs`, dan `public/uploads/logos` memiliki izin tulis (`0755` atau `0775` sesuai user web server).
8. **Aktifkan HTTPS**: Gunakan sertifikat SSL (Let's Encrypt) agar cookie sesi (`secure => true`) aktif otomatis.

---

## 5. Panduan Backup & Restore Database

### Backup via Command Line (`mysqldump`)
```bash
mysqldump -h 127.0.0.1 -u root -p kerjasela_db > backup_kerjasela_$(date +%Y%m%d).sql
```
*(Di Windows PowerShell tanpa `date`, gunakan nama file eksplisit misalnya `backup_kerjasela_20261204.sql`.)*

Selain database, cadangkan juga folder upload pengguna secara berkala:
- `public/uploads/cvs/`
- `public/uploads/logos/`

### Restore Database
```bash
mysql -h 127.0.0.1 -u root -p kerjasela_db < backup_kerjasela_20261204.sql
```
Atau melalui menu **Import** di phpMyAdmin / HeidiSQL.

---

## 6. Panduan Update Versi Aplikasi

1. **Backup** terlebih dahulu database serta file `.env` / `config/local.php` dan isi folder `public/uploads/`.
2. Unduh paket rilis terbaru KerjaSela.
3. Timpa folder kode aplikasi (`app/`, `public/assets/`, `routes/`, `docs/`), **jangan menimpa** `.env`, `config/local.php`, `public/uploads/`, dan `storage/logs/`.
4. Jika terdapat perubahan skema SQL pada versi baru (tercatat di `CHANGELOG.md`), jalankan skrip migrasi SQL sebelum membuka kembali aplikasi.
5. Jalankan `php tests/check_requirements.php` dan `php tests/lint_all.php` untuk memastikan tidak ada kendala setelah update.
