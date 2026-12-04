<?php
namespace App\Controllers;

use App\Core\Controller;

/**
 * Controller khusus mode lokal (APP_ENV=local) untuk memeriksa seluruh halaman utama
 * dan tiga dashboard di browser sebelum MySQL dijalankan.
 */
class PreviewController extends Controller
{
    public function index(): void
    {
        $this->ensureLocal();
        $this->render('preview/index', [
            'pageTitle' => 'Pratinjau Desain Frontend',
            'activeNav' => '',
        ]);
    }

    public function home(): void
    {
        $this->ensureLocal();
        $this->render('home/index', [
            'pageTitle' => 'Pratinjau Landing Page',
            'activeNav' => 'home',
            'categories' => $this->sampleCategories(),
            'latestJobs' => $this->sampleJobs(),
            'stats' => [
                'active_jobs' => 24,
                'verified_companies' => 12,
                'categories' => 8,
            ],
        ]);
    }

    public function jobs(): void
    {
        $this->ensureLocal();
        $this->render('jobs/index', [
            'pageTitle' => 'Pratinjau Cari Lowongan',
            'activeNav' => 'jobs',
            'filters' => [
                'q' => trim((string) ($_GET['q'] ?? '')),
                'location' => trim((string) ($_GET['location'] ?? '')),
                'category' => trim((string) ($_GET['category'] ?? '')),
                'job_type' => trim((string) ($_GET['job_type'] ?? '')),
                'schedule' => trim((string) ($_GET['schedule'] ?? '')),
                'salary_min' => trim((string) ($_GET['salary_min'] ?? '')),
            ],
            'jobs' => $this->sampleJobs(),
            'pagination' => ['page' => 1, 'total_pages' => 2, 'total' => 12],
            'categories' => $this->sampleCategories(),
            'savedJobIds' => [1],
        ]);
    }

    public function jobDetail(): void
    {
        $this->ensureLocal();
        $job = $this->sampleJobs()[0];
        $job['company_description'] = 'Studio produk digital yang membantu UMKM membangun aplikasi kasir, toko online, dan branding visual dengan jam kerja fleksibel bagi mahasiswa.';
        $job['company_address'] = 'Jl. Kemang Raya No. 42, Jakarta Selatan';
        $job['company_size'] = '11-50 Karyawan';
        $job['website'] = 'https://example.com';
        $job['description'] = "Membantu tim engineering mengembangkan modul dashboard web menggunakan PHP Native dan MySQL.\nCocok bagi mahasiswa semester 3-7 yang ingin memperoleh pengalaman proyek nyata tanpa mengganggu jadwal kuliah.";
        $job['responsibilities'] = "- Mengembangkan fitur CRUD dan integrasi database\n- Menguji fungsionalitas form dan validasi\n- Sinkronisasi harian singkat secara daring";
        $job['requirements'] = "- Mahasiswa aktif jurusan Informatika / Sistem Informasi / setara\n- Memahami dasar PHP, HTML, CSS, dan SQL\n- Komitmen kerja 15 jam/minggu";

        $this->render('jobs/show', [
            'pageTitle' => $job['title'],
            'activeNav' => 'jobs',
            'job' => $job,
            'skills' => ['PHP', 'MySQL', 'Bootstrap 5', 'Git'],
            'isSaved' => true,
            'existingApplication' => null,
            'studentProfile' => null,
            'recommendation' => [
                'score' => 92,
                'reasons' => ['Sesuai kategori minat (Teknologi & Web)', 'Skill cocok: PHP, MySQL', 'Jadwal cocok (Shift Sore)', 'Lokasi sesuai (Jakarta)'],
            ],
        ]);
    }

    public function studentDashboard(): void
    {
        $this->ensureLocal();
        $previewUser = [
            'id' => 101,
            'name' => 'Naufal Pratama (Preview)',
            'email' => 'mahasiswa.preview@kerjasela.local',
            'role' => 'student',
            'status' => 'active',
        ];
        flash('info', 'Mode Pratinjau UI Dashboard Mahasiswa (data sampel tampilan).');

        $this->render('student/dashboard', [
            'previewUser' => $previewUser,
            'pageTitle' => 'Dashboard Mahasiswa',
            'pageSubtitle' => 'Ringkasan lamaran, jadwal, dan rekomendasi pekerjaan',
            'activeMenu' => 'dashboard',
            'unreadNotifications' => 2,
            'profile' => [
                'university' => 'Universitas Indonesia',
                'major' => 'Sistem Informasi',
                'semester' => 5,
                'location' => 'Jakarta',
                'skills' => json_encode(['PHP', 'MySQL', 'Bootstrap 5', 'Figma']),
                'available_schedule' => json_encode(['Shift Sore', 'Akhir Pekan', 'Fleksibel']),
                'cv_path' => 'preview.pdf',
                'cv_original_name' => 'CV_Naufal_Pratama.pdf',
            ],
            'stats' => ['total' => 6, 'pending' => 2, 'reviewed' => 2, 'accepted' => 1, 'rejected' => 1, 'saved' => 4],
            'recentApplications' => [
                ['job_title' => 'Junior Web Developer Part-Time', 'company_name' => 'Ruang Sela Studio', 'status' => 'reviewed'],
                ['job_title' => 'UI/UX Design Intern (Remote)', 'company_name' => 'Aksara Digital', 'status' => 'accepted'],
                ['job_title' => 'Admin Operasional Proyek', 'company_name' => 'Kopi Sela Roastery', 'status' => 'pending'],
            ],
            'recommendations' => [
                [
                    'id' => 1,
                    'title' => 'Junior Web Developer Part-Time (PHP & MySQL)',
                    'company_name' => 'Ruang Sela Studio',
                    'location' => 'Jakarta',
                    'job_type' => 'part-time',
                    'schedule_summary' => 'Senin-Jumat Shift Sore (15 jam/minggu)',
                    'match_score' => 92,
                    'match_reasons' => ['Sesuai kategori minat', 'Skill cocok: PHP, MySQL', 'Jadwal cocok (Shift Sore)'],
                ],
                [
                    'id' => 2,
                    'title' => 'UI/UX Design Intern (Remote Fleksibel)',
                    'company_name' => 'Aksara Digital',
                    'location' => 'Remote',
                    'job_type' => 'internship',
                    'schedule_summary' => 'Fleksibel (20 jam/minggu)',
                    'match_score' => 84,
                    'match_reasons' => ['Skill cocok: Figma', 'Dapat dikerjakan remote', 'Jadwal kerja fleksibel'],
                ],
            ],
        ], 'dashboard');
    }

    public function companyDashboard(): void
    {
        $this->ensureLocal();
        $previewUser = [
            'id' => 201,
            'name' => 'HR Ruang Sela (Preview)',
            'email' => 'hr.preview@kerjasela.local',
            'role' => 'company',
            'status' => 'active',
        ];
        flash('info', 'Mode Pratinjau UI Dashboard Perusahaan (data sampel tampilan).');

        $this->render('company/dashboard', [
            'previewUser' => $previewUser,
            'pageTitle' => 'Dashboard Perusahaan',
            'pageSubtitle' => 'Ruang Sela Digital Studio',
            'activeMenu' => 'dashboard',
            'unreadNotifications' => 3,
            'company' => [
                'company_name' => 'Ruang Sela Digital Studio',
                'verification_status' => 'pending',
            ],
            'stats' => [
                'total_jobs' => 5,
                'active_jobs' => 4,
                'total_applicants' => 18,
                'new_applicants' => 6,
                'reviewed' => 5,
                'accepted' => 4,
                'rejected' => 3,
            ],
            'jobs' => [
                ['id' => 1, 'title' => 'Junior Web Developer Part-Time', 'job_type' => 'part-time', 'schedule_summary' => 'Shift Sore', 'applicant_count' => 9, 'status' => 'active'],
                ['id' => 2, 'title' => 'UI/UX Design Intern', 'job_type' => 'internship', 'schedule_summary' => 'Remote Fleksibel', 'applicant_count' => 6, 'status' => 'active'],
                ['id' => 3, 'title' => 'Admin Operasional', 'job_type' => 'part-time', 'schedule_summary' => 'Shift Pagi', 'applicant_count' => 3, 'status' => 'closed'],
            ],
            'recentApplicants' => [
                ['id' => 1, 'student_name' => 'Naufal Pratama', 'university' => 'UI', 'major' => 'Sistem Informasi', 'job_title' => 'Junior Web Developer Part-Time', 'created_at' => date('Y-m-d H:i:s'), 'status' => 'pending'],
                ['id' => 2, 'student_name' => 'Sinta Maharani', 'university' => 'ITB', 'major' => 'DKV', 'job_title' => 'UI/UX Design Intern', 'created_at' => date('Y-m-d H:i:s'), 'status' => 'reviewed'],
            ],
        ], 'dashboard');
    }

    public function adminDashboard(): void
    {
        $this->ensureLocal();
        $previewUser = [
            'id' => 1,
            'name' => 'Administrator (Preview)',
            'email' => 'admin.preview@kerjasela.local',
            'role' => 'admin',
            'status' => 'active',
        ];
        flash('info', 'Mode Pratinjau UI Dashboard Admin (data sampel tampilan).');

        $this->render('admin/dashboard', [
            'previewUser' => $previewUser,
            'pageTitle' => 'Dashboard Administrator',
            'pageSubtitle' => 'Statistik platform, verifikasi perusahaan, dan audit aktivitas',
            'activeMenu' => 'dashboard',
            'unreadNotifications' => 1,
            'stats' => [
                'students' => 142,
                'companies' => 28,
                'total_jobs' => 46,
                'active_jobs' => 34,
                'total_applications' => 219,
                'pending_verifications' => 4,
            ],
            'appStatusCounts' => ['pending' => 72, 'reviewed' => 68, 'accepted' => 49, 'rejected' => 30],
            'jobTypeCounts' => ['part-time' => 22, 'internship' => 15, 'freelance' => 9],
            'recentLogs' => [
                ['created_at' => date('Y-m-d H:i:s'), 'actor_name' => 'Admin KerjaSela', 'actor_role' => 'admin', 'action' => 'admin.company_verification_updated', 'target_type' => 'company_profile', 'target_id' => 301, 'ip_address' => '127.0.0.1'],
                ['created_at' => date('Y-m-d H:i:s'), 'actor_name' => 'HR Studio', 'actor_role' => 'company', 'action' => 'job.created', 'target_type' => 'job', 'target_id' => 401, 'ip_address' => '127.0.0.1'],
            ],
        ], 'dashboard');
    }

    private function ensureLocal(): void
    {
        if (ks_config('app', 'env', 'local') === 'production') {
            http_response_code(404);
            exit('Not Found');
        }
    }

    private function sampleCategories(): array
    {
        return [
            ['name' => 'Teknologi & Web', 'slug' => 'teknologi-web', 'icon' => 'bi-code-slash', 'job_count' => 8],
            ['name' => 'Desain & Kreatif', 'slug' => 'desain-kreatif', 'icon' => 'bi-palette', 'job_count' => 6],
            ['name' => 'Pemasaran & Media Sosial', 'slug' => 'pemasaran-media-sosial', 'icon' => 'bi-megaphone', 'job_count' => 5],
            ['name' => 'F&B & Hospitality', 'slug' => 'fb-hospitality', 'icon' => 'bi-cup-hot', 'job_count' => 5],
        ];
    }

    private function sampleJobs(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Junior Web Developer Part-Time (PHP & MySQL)',
                'company_name' => 'Ruang Sela Studio',
                'logo_path' => '',
                'verification_status' => 'verified',
                'job_type' => 'part-time',
                'work_mode' => 'hybrid',
                'location' => 'Jakarta',
                'category_name' => 'Teknologi & Web',
                'schedule_summary' => 'Senin-Jumat (Shift Sore / Fleksibel)',
                'hours_per_week' => 15,
                'salary_min' => 1800000,
                'salary_max' => 2500000,
                'salary_period' => 'month',
                'is_salary_negotiable' => false,
                'quota' => 2,
                'deadline' => date('Y-m-d', strtotime('+20 days')),
                'status' => 'active',
            ],
            [
                'id' => 2,
                'title' => 'Barista & Kasir Part-Time Shift Sore',
                'company_name' => 'Kopi Sela Roastery',
                'logo_path' => '',
                'verification_status' => 'verified',
                'job_type' => 'part-time',
                'work_mode' => 'onsite',
                'location' => 'Bandung',
                'category_name' => 'F&B & Hospitality',
                'schedule_summary' => 'Akhir Pekan & Shift Sore (16.00 - 21.00)',
                'hours_per_week' => 18,
                'salary_min' => 1200000,
                'salary_max' => 1600000,
                'salary_period' => 'month',
                'is_salary_negotiable' => false,
                'quota' => 3,
                'deadline' => date('Y-m-d', strtotime('+18 days')),
                'status' => 'active',
            ],
            [
                'id' => 3,
                'title' => 'UI/UX Design Intern (Remote Fleksibel)',
                'company_name' => 'Aksara Digital',
                'logo_path' => '',
                'verification_status' => 'pending',
                'job_type' => 'internship',
                'work_mode' => 'remote',
                'location' => 'Remote / Yogyakarta',
                'category_name' => 'Desain & Kreatif',
                'schedule_summary' => 'Fleksibel (20 jam/minggu)',
                'hours_per_week' => 20,
                'salary_min' => 1500000,
                'salary_max' => 2200000,
                'salary_period' => 'month',
                'is_salary_negotiable' => false,
                'quota' => 2,
                'deadline' => date('Y-m-d', strtotime('+30 days')),
                'status' => 'active',
            ],
        ];
    }
}
