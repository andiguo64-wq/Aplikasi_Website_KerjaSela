# Dokumentasi Database `kerjasela_db`

Skema database didefinisikan di `database/database.sql` dan mendukung **MySQL 8.0+** serta **MariaDB 10.4+** dengan engine `InnoDB` dan charset `utf8mb4`.

---

## Daftar Tabel (11 Tabel Inti)

1. **`users`**
   - Menyimpan seluruh akun (`student`, `company`, `admin`), status (`active`, `inactive`, `suspended`), `password_hash`, dan `last_login_at`.
   - Constraint: `UNIQUE KEY uq_users_email (email)`.

2. **`student_profiles`**
   - Relasi 1:1 dengan `users` (`user_id UNIQUE FK ON DELETE CASCADE`).
   - Menyimpan universitas, prodi, semester, bio, keterampilan (`skills` JSON), kategori minat, jenis pekerjaan minat, jadwal tersedia (`available_schedule` JSON), lokasi, serta metadata CV (`cv_path`, `cv_original_name`).

3. **`company_profiles`**
   - Relasi 1:1 dengan `users` (`user_id UNIQUE FK ON DELETE CASCADE`).
   - Menyimpan nama perusahaan, slug unik, industri, skala tim, alamat, kota, deskripsi, kontak, `logo_path`, serta status verifikasi (`unverified`, `pending`, `verified`, `rejected`), catatan verifikasi, dan `verified_by`.

4. **`categories`**
   - Kategori lowongan pekerjaan (`slug UNIQUE`), ikon Bootstrap Icons, deskripsi, dan flag `is_active`.
   - Master 8 kategori awal otomatis terisi saat mengimpor `database.sql`.

5. **`jobs`**
   - Relasi N:1 ke `company_profiles` (`ON DELETE CASCADE`) dan `categories` (`ON DELETE RESTRICT`).
   - Menyimpan judul, `job_type` (`part-time`, `internship`, `freelance`), `work_mode` (`onsite`, `remote`, `hybrid`), lokasi, jadwal (`schedule_days`, `schedule_shifts`, `schedule_summary`, `hours_per_week`), rentang gaji + periode, deskripsi, tanggung jawab, persyaratan, kuota, batas waktu, dan status (`active`, `closed`, `draft`, `suspended`).

6. **`job_skills`**
   - Relasi N:1 ke `jobs` (`ON DELETE CASCADE`) dengan `UNIQUE KEY (job_id, skill_name)`.

7. **`applications`**
   - Relasi N:1 ke `jobs` dan `users` (student).
   - Mencegah lamaran ganda di level database melalui `UNIQUE KEY uq_application_job_student (job_id, student_id)`.
   - Menyimpan `cover_letter`, snapshot CV (`cv_snapshot_path`, `cv_snapshot_name`), status (`pending`, `reviewed`, `accepted`, `rejected`), dan `company_note`.

8. **`saved_jobs`**
   - Relasi N:1 ke `users` dan `jobs` dengan `UNIQUE KEY (student_id, job_id)`.

9. **`notifications`**
   - Notifikasi in-app untuk seluruh role (`title`, `message`, `type`, `link_url`, `is_read`, `read_at`).

10. **`password_resets`**
    - Token reset kata sandi yang disimpan dalam bentuk hash SHA-256 (`token_hash`), masa berlaku 1 jam (`expires_at`), dan `used_at`.

11. **`audit_logs`**
    - Rekam jejak aktivitas penting sistem dan admin (`actor_user_id`, `action`, `target_type`, `target_id`, `details` JSON, `ip_address`, `user_agent`, `created_at`).
