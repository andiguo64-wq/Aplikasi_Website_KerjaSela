<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Job;

class HomeController extends Controller
{
    public function index(): void
    {
        $categoryModel = new Category();
        $jobModel = new Job();
        $companyModel = new CompanyProfile();

        $categories = $categoryModel->activeWithJobCounts();
        $latestJobs = $jobModel->latestActive(6);

        $this->render('home/index', [
            'pageTitle' => '',
            'activeNav' => 'home',
            'categories' => $categories,
            'latestJobs' => $latestJobs,
            'stats' => [
                'active_jobs' => $jobModel->countActive(),
                'verified_companies' => $companyModel->countVerified(),
                'categories' => count($categories),
            ],
        ]);
    }

    public function about(): void
    {
        $this->render('home/about', [
            'pageTitle' => 'Tentang Kami',
            'activeNav' => 'about',
        ]);
    }
}
