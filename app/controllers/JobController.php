<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Application;
use App\Models\Category;
use App\Models\Job;
use App\Models\SavedJob;
use App\Models\StudentProfile;
use App\Services\RecommendationService;

class JobController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'location' => trim((string) ($_GET['location'] ?? '')),
            'category' => trim((string) ($_GET['category'] ?? '')),
            'job_type' => trim((string) ($_GET['job_type'] ?? '')),
            'schedule' => trim((string) ($_GET['schedule'] ?? '')),
            'salary_min' => trim((string) ($_GET['salary_min'] ?? '')),
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ks_config('branding', 'site.jobs_per_page', 9);

        $jobModel = new Job();
        $result = $jobModel->searchPublic($filters, $page, $perPage);
        $categories = (new Category())->allActive();

        $savedJobIds = [];
        if (is_role('student')) {
            $savedJobIds = (new SavedJob())->savedIdsForStudent((int) auth_user()['id']);
        }

        $this->render('jobs/index', [
            'pageTitle' => 'Cari Lowongan',
            'activeNav' => 'jobs',
            'filters' => $filters,
            'jobs' => $result['items'],
            'pagination' => $result['pagination'],
            'categories' => $categories,
            'savedJobIds' => $savedJobIds,
        ]);
    }

    public function show(string $id): void
    {
        $jobId = (int) $id;
        $jobModel = new Job();
        $job = $jobModel->findDetailById($jobId);

        if (!$job || ($job['status'] === 'draft' && !is_role('admin') && (!is_role('company') || (int) $job['company_user_id'] !== (int) auth_user()['id']))) {
            http_response_code(404);
            $this->render('errors/error', [
                'errorCode' => 404,
                'errorMessage' => 'Lowongan yang kamu cari tidak ditemukan atau sudah tidak tersedia.',
            ], 'none');
            return;
        }

        $jobModel->incrementViews($jobId);
        $skills = $jobModel->getSkills($jobId);

        $isSaved = false;
        $existingApplication = null;
        $studentProfile = null;
        $recommendation = null;

        if (is_role('student')) {
            $studentId = (int) auth_user()['id'];
            $isSaved = (new SavedJob())->isSaved($studentId, $jobId);
            $existingApplication = (new Application())->findByJobAndStudent($jobId, $studentId);
            $studentProfile = (new StudentProfile())->findByUserId($studentId);
            if ($studentProfile) {
                $eval = (new RecommendationService())->scoreJob($studentProfile, $job, $skills);
                if ($eval['score'] > 0 && $eval['reasons'] !== []) {
                    $recommendation = $eval;
                }
            }
        }

        $this->render('jobs/show', [
            'pageTitle' => $job['title'],
            'activeNav' => 'jobs',
            'job' => $job,
            'skills' => $skills,
            'isSaved' => $isSaved,
            'existingApplication' => $existingApplication,
            'studentProfile' => $studentProfile,
            'recommendation' => $recommendation,
        ]);
    }
}
