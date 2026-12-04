# Panduan Konfigurasi & Kustomisasi Komersial

KerjaSela dirancang agar mudah di-rebrand dan disesuaikan untuk kebutuhan kampus, inkubator bisnis, maupun produk komersial tanpa memodifikasi kode inti.

---

## 1. Metode Konfigurasi

Anda dapat memilih salah satu atau mengombinasikan dua mekanisme berikut:
1. **`.env`** (salin dari `.env.example`) — cocok untuk pengaturan environment, database, dan batas upload.
2. **`config/local.php`** (salin dari `config/config.example.php`) — cocok untuk kustomisasi branding lengkap (warna, kontak, logo, pengaturan situs).

Keduanya tercantum di `.gitignore` sehingga aman dan tidak ikut tertimpa saat update Git.

---

## 2. Kustomisasi Identitas Visual (Branding)

Edit bagian `'branding'` pada `config/local.php`:

```php
'branding' => [
    'app_name' => 'NamaPortalAnda',
    'tagline' => 'Tagline Portal Anda',
    'logo_path' => 'logo-kustom.png', // Letakkan file gambar di public/assets/images/
    'colors' => [
        'navy' => '#14213D',
        'primary' => '#2563EB',
        'light_blue' => '#EFF6FF',
        'background' => '#F8FAFC',
        'surface' => '#FFFFFF',
        'text_main' => '#172033',
        'text_secondary' => '#64748B',
    ],
    'contact' => [
        'email' => 'cs@portalanda.id',
        'phone' => '+62 21 5550 9999',
        'address' => 'Alamat Kantor Anda',
    ],
    'site' => [
        'meta_description' => 'Deskripsi SEO portal Anda.',
        'jobs_per_page' => 9,
        'max_cv_size_bytes' => 2097152,
        'max_logo_size_bytes' => 2097152,
    ],
],
```

Seluruh halaman publik maupun dashboard secara otomatis menerapkan nilai warna tersebut melalui variabel CSS `--ks-*`.

---

## 3. Pengaturan Email / Lupa Kata Sandi

Secara default `MAIL_ENABLED=false` agar aplikasi tetap berjalan lancar di localhost (Laragon/XAMPP) tanpa server SMTP.
- Jika server hosting Anda telah mendukung fungsi `mail()` PHP atau relay SMTP lokal, ubah `MAIL_ENABLED=true` (atau `'mail' => ['enabled' => true]` di `config/local.php`) dan atur `MAIL_FROM_ADDRESS`.
- Apabila `MAIL_ENABLED=false`, halaman `/forgot-password` akan menampilkan informasi aman kepada pengguna untuk menghubungi administrator sistem (tidak memalsukan pengiriman email).

---

## 4. Mode Produksi vs Lokal

| Pengaturan | Lokal (Dev) | Produksi |
|---|---|---|
| `APP_ENV` | `local` | `production` |
| `APP_DEBUG` | `true` | `false` |
| Error DB | Pesan log ke `storage/logs/` | Pesan generik aman ke user |
| `seed.sql` | Boleh diimpor untuk demo | **Jangan** diimpor |
