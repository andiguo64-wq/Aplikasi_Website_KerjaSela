-- ============================================================================
-- KerjaSela DEMO Seed Data
-- PERHATIAN: Data berikut adalah DATA DEMO fiktif untuk evaluasi/pengembangan.
-- Jangan gunakan data demo ini di lingkungan produksi.
-- Untuk membuat akun Administrator yang aman, jalankan:
--   php database/create_admin.php
-- ============================================================================

USE `kerjasela_db`;

-- Demo Password Akun Mahasiswa: DemoStudent#2026
-- Demo Password Akun Perusahaan: DemoCompany#2026

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `status`, `email_verified_at`) VALUES
(101, '[DEMO] Naufal Pratama', 'mahasiswa.demo@kerjasela.local', '$2y$10$JyjfvzPKgrTXTY3HSX/pm.q2Ywn7JblUQMwkaoZHFUNywZ0oi.yFS', 'student', 'active', NOW()),
(102, '[DEMO] Sinta Maharani', 'sinta.demo@kerjasela.local', '$2y$10$JyjfvzPKgrTXTY3HSX/pm.q2Ywn7JblUQMwkaoZHFUNywZ0oi.yFS', 'student', 'active', NOW()),
(201, '[DEMO] HR Ruang Sela Studio', 'hr.studio@kerjasela.local', '$2y$10$ZvMWNhqV.AQkqDzo8xTgTeFnWVWJs1wwDR0LzKNJzmaUDghIBJPwq', 'company', 'active', NOW()),
(202, '[DEMO] Owner Kopi Sela Roastery', 'owner.kopi@kerjasela.local', '$2y$10$ZvMWNhqV.AQkqDzo8xTgTeFnWVWJs1wwDR0LzKNJzmaUDghIBJPwq', 'company', 'active', NOW()),
(203, '[DEMO] Aksara Edukasi Digital', 'rekrut.aksara@kerjasela.local', '$2y$10$ZvMWNhqV.AQkqDzo8xTgTeFnWVWJs1wwDR0LzKNJzmaUDghIBJPwq', 'company', 'active', NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `student_profiles` (`user_id`, `university`, `major`, `semester`, `bio`, `skills`, `preferred_categories`, `preferred_job_types`, `available_schedule`, `schedule_notes`, `location`, `phone`) VALUES
(101, 'Universitas Indonesia', 'Sistem Informasi', 5, '[DEMO] Mahasiswa semester 5 yang tertarik pada pengembangan web PHP, manajemen data, dan desain antarmuka.', '["PHP","MySQL","HTML/CSS","UI/UX","Excel"]', '[1,2]', '["part-time","internship","freelance"]', '["Senin-Jumat","Shift Sore","Akhir Pekan","Fleksibel"]', 'Kosong setiap Senin & Rabu sore, serta penuh di hari Sabtu.', 'Jakarta', '08120000101'),
(102, 'Institut Teknologi Bandung', 'Desain Komunikasi Visual', 4, '[DEMO] Mahasiswa DKV berpengalaman mengelola konten Instagram dan fotografi produk UMKM.', '["Canva","Figma","Fotografi","Copywriting","Social Media"]', '[2,3,8]', '["part-time","freelance"]', '["Akhir Pekan","Fleksibel","Shift Sore"]', 'Tersedia fleksibel sore hari dan akhir pekan.', 'Bandung', '08120000102')
ON DUPLICATE KEY UPDATE `university` = VALUES(`university`);

INSERT INTO `company_profiles` (`id`, `user_id`, `company_name`, `slug`, `industry`, `company_size`, `address`, `city`, `description`, `website`, `contact_email`, `contact_phone`, `verification_status`, `verified_at`) VALUES
(301, 201, '[DEMO] Ruang Sela Digital Studio', 'demo-ruang-sela-studio', 'Teknologi & Kreatif', '11-50 Karyawan', 'Jl. Kemang Raya No. 42, Jakarta Selatan', 'Jakarta', '[DEMO] Studio produk digital yang membantu UMKM membangun website, sistem kasir, dan identitas visual.', 'https://example.com/ruangsela', 'hr.studio@kerjasela.local', '021-5550-301', 'verified', NOW()),
(302, 202, '[DEMO] Kopi Sela Roastery', 'demo-kopi-sela-roastery', 'F&B / UMKM', '1-10 Karyawan', 'Jl. Dago Atas No. 18, Bandung', 'Bandung', '[DEMO] Kedai kopi dan roastery lokal yang membuka kesempatan shift ramah jadwal kuliah bagi mahasiswa.', 'https://example.com/kopisela', 'owner.kopi@kerjasela.local', '022-5550-302', 'verified', NOW()),
(303, 203, '[DEMO] Aksara Edukasi Digital', 'demo-aksara-edukasi', 'EdTech', '11-50 Karyawan', 'Jl. Kaliurang KM 6, Sleman', 'Yogyakarta', '[DEMO] Lembaga bimbingan belajar daring dan penyedia materi pembelajaran interaktif.', 'https://example.com/aksara', 'rekrut.aksara@kerjasela.local', '0274-5550-303', 'pending', NULL)
ON DUPLICATE KEY UPDATE `company_name` = VALUES(`company_name`);

INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `job_type`, `work_mode`, `location`, `schedule_days`, `schedule_shifts`, `schedule_summary`, `hours_per_week`, `salary_min`, `salary_max`, `salary_period`, `is_salary_negotiable`, `description`, `responsibilities`, `requirements`, `quota`, `deadline`, `status`) VALUES
(401, 301, 1, '[DEMO] Junior Web Developer Part-Time (PHP & MySQL)', 'demo-junior-web-dev-php-401', 'part-time', 'hybrid', 'Jakarta', '["Senin-Jumat","Fleksibel"]', '["Shift Sore","Fleksibel"]', 'Senin-Jumat (Shift Sore / Fleksibel 15 jam/minggu)', 15, 1800000, 2500000, 'month', 0,
 '[DEMO] Membantu tim engineering mengembangkan fitur dashboard UMKM berbasis PHP dan MySQL dengan jam kerja fleksibel mengikuti kalender kuliah.',
 '- Mengembangkan modul CRUD dan integrasi database MySQL\n- Melakukan perbaikan bug ringan dan pengujian fitur\n- Berkoordinasi harian singkat secara daring',
 '- Mahasiswa aktif minimal semester 3 jurusan TI/SI/setara\n- Memahami dasar PHP, HTML, CSS, dan query SQL\n- Mampu bekerja 15 jam/minggu secara konsisten', 2, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'active'),

(402, 302, 5, '[DEMO] Barista & Kasir Part-Time Shift Sore / Akhir Pekan', 'demo-barista-kasir-sore-402', 'part-time', 'onsite', 'Bandung', '["Senin-Jumat","Akhir Pekan"]', '["Shift Sore","Akhir Pekan"]', 'Akhir Pekan & Shift Sore (16.00 - 21.00 WIB)', 18, 1200000, 1600000, 'month', 0,
 '[DEMO] Bergabung bersama tim kedai Kopi Sela untuk shift sore dan akhir pekan. Cocok bagi mahasiswa yang kuliah pagi hingga siang.',
 '- Menyiapkan minuman kopi dan non-kopi sesuai standar resep\n- Mengoperasikan mesin kasir dan melayani pelanggan\n- Menjaga kebersihan area bar selama shift berlangsung',
 '- Mahasiswa aktif di Bandung dan sekitarnya\n- Ramah, komunikatif, dan bersedia bekerja di akhir pekan\n- Pengalaman barista menjadi nilai tambah (tersedia pelatihan)', 3, DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'active'),

(403, 301, 2, '[DEMO] UI/UX Design Intern (Remote Fleksibel)', 'demo-ui-ux-design-intern-403', 'internship', 'remote', 'Remote / Jakarta', '["Senin-Jumat","Fleksibel"]', '["Fleksibel"]', 'Fleksibel (Remote 20 jam/minggu)', 20, 1500000, 2200000, 'month', 0,
 '[DEMO] Program magang desain produk digital selama 3 bulan dengan bimbingan langsung dari Product Designer.',
 '- Membuat wireframe dan prototipe antarmuka di Figma\n- Merancang komponen UI yang konsisten\n- Mendokumentasikan design handoff untuk tim developer',
 '- Menguasai dasar Figma\n- Memiliki portofolio tugas kuliah atau proyek pribadi\n- Komitmen magang minimal 3 bulan', 2, DATE_ADD(CURDATE(), INTERVAL 40 DAY), 'active'),

(404, 302, 3, '[DEMO] Freelance Content Creator & Admin Instagram UMKM', 'demo-freelance-content-creator-404', 'freelance', 'hybrid', 'Bandung', '["Akhir Pekan","Fleksibel"]', '["Fleksibel","Akhir Pekan"]', 'Fleksibel (Kunjungan toko 1x di Akhir Pekan)', 10, 900000, 1400000, 'month', 0,
 '[DEMO] Mengelola kalender konten Reels/Instagram Kopi Sela dan dokumentasi menu musiman.',
 '- Memproduksi 12 konten visual/video pendek per bulan\n- Menulis caption yang relevan dengan audiens mahasiswa\n- Membalas komentar dan pesan masuk dasar',
 '- Menguasai Canva atau aplikasi edit video seluler\n- Peka terhadap tren media sosial lokal\n- Berdomisili di Bandung agar dapat mengambil foto produk', 1, DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'active'),

(405, 303, 6, '[DEMO] Tutor Matematika & Logika Pemrograman Dasar', 'demo-tutor-matematika-405', 'part-time', 'remote', 'Yogyakarta / Remote', '["Senin-Jumat","Akhir Pekan"]', '["Shift Sore","Shift Malam"]', 'Shift Sore / Malam (18.30 - 20.30 WIB)', 12, 1000000, 1800000, 'month', 0,
 '[DEMO] Mengajar kelas kecil siswa SMA secara daring pada malam hari tanpa mengganggu perkuliahan siang.',
 '- Memandu sesi belajar interaktif via video conference\n- Menyusun latihan soal mingguan\n- Memberikan laporan perkembangan singkat siswa',
 '- Mahasiswa aktif dengan IPK minimal 3.20\n- Sabar dalam menjelaskan konsep secara runtut\n- Koneksi internet stabil', 4, DATE_ADD(CURDATE(), INTERVAL 35 DAY), 'active'),

(406, 301, 4, '[DEMO] Admin Operasional & Input Data Proyek', 'demo-admin-operasional-406', 'part-time', 'remote', 'Jakarta', '["Senin-Jumat"]', '["Shift Pagi","Fleksibel"]', 'Senin-Jumat (Shift Pagi 08.00 - 12.00 / Fleksibel)', 16, 1300000, 1700000, 'month', 0,
 '[DEMO] Membantu pencatatan invoice, rekap jadwal proyek, dan dokumentasi administrasi klien.',
 '- Mengelola spreadsheet pencatatan tugas dan tenggat proyek\n- Menyiapkan dokumen penawaran dasar\n- Berkoordinasi dengan manajer proyek',
 '- Teliti menggunakan Excel / Google Sheets\n- Komunikatif dan rapi dalam pengarsipan digital', 1, DATE_ADD(CURDATE(), INTERVAL 18 DAY), 'active')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

INSERT INTO `job_skills` (`job_id`, `skill_name`) VALUES
(401, 'PHP'), (401, 'MySQL'), (401, 'HTML/CSS'),
(402, 'Komunikasi'), (402, 'Kasir POS'), (402, 'Pelayanan Pelanggan'),
(403, 'Figma'), (403, 'UI/UX'), (403, 'Prototyping'),
(404, 'Canva'), (404, 'Fotografi'), (404, 'Social Media'),
(405, 'Matematika'), (405, 'Public Speaking'), (405, 'Pemrograman Dasar'),
(406, 'Excel'), (406, 'Administrasi'), (406, 'Google Workspace')
ON DUPLICATE KEY UPDATE `skill_name` = VALUES(`skill_name`);

INSERT INTO `saved_jobs` (`student_id`, `job_id`) VALUES
(101, 401),
(101, 403)
ON DUPLICATE KEY UPDATE `created_at` = VALUES(`created_at`);

INSERT INTO `notifications` (`user_id`, `title`, `message`, `type`, `link_url`, `is_read`) VALUES
(101, 'Selamat Datang di KerjaSela (Demo)', 'Lengkapi keterampilan dan unggah CV PDF agar peluang diterima semakin tinggi.', 'info', '/student/profile', 0),
(201, 'Akun Perusahaan Terverifikasi (Demo)', 'Perusahaan Anda berstatus terverifikasi dan siap menerima lamaran mahasiswa.', 'verification', '/company/dashboard', 0)
;
