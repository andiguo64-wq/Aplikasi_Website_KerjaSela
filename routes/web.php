<?php

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\CompanyController;
use App\Controllers\HomeController;
use App\Controllers\JobController;
use App\Controllers\NotificationController;
use App\Controllers\PreviewController;
use App\Controllers\StudentController;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\CompanyMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\StudentMiddleware;

// Public routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/jobs', [JobController::class, 'index']);
$router->get('/jobs/{id}', [JobController::class, 'show']);

// Auth routes
$router->get('/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]);
$router->post('/login', [AuthController::class, 'login'], [GuestMiddleware::class]);
$router->get('/register/student', [AuthController::class, 'showRegisterStudent'], [GuestMiddleware::class]);
$router->post('/register/student', [AuthController::class, 'registerStudent'], [GuestMiddleware::class]);
$router->get('/register/company', [AuthController::class, 'showRegisterCompany'], [GuestMiddleware::class]);
$router->post('/register/company', [AuthController::class, 'registerCompany'], [GuestMiddleware::class]);
$router->get('/forgot-password', [AuthController::class, 'showForgotPassword'], [GuestMiddleware::class]);
$router->post('/forgot-password', [AuthController::class, 'sendResetLink'], [GuestMiddleware::class]);
$router->get('/reset-password', [AuthController::class, 'showResetPassword'], [GuestMiddleware::class]);
$router->post('/reset-password', [AuthController::class, 'resetPassword'], [GuestMiddleware::class]);
$router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

// Shared authenticated notifications
$router->get('/notifications', [NotificationController::class, 'index'], [AuthMiddleware::class]);
$router->post('/notifications/{id}/read', [NotificationController::class, 'markRead'], [AuthMiddleware::class]);
$router->post('/notifications/read-all', [NotificationController::class, 'markAllRead'], [AuthMiddleware::class]);

// Student routes
$router->get('/student/dashboard', [StudentController::class, 'dashboard'], [StudentMiddleware::class]);
$router->get('/student/profile', [StudentController::class, 'profile'], [StudentMiddleware::class]);
$router->post('/student/profile', [StudentController::class, 'updateProfile'], [StudentMiddleware::class]);
$router->get('/student/cv/download', [StudentController::class, 'downloadOwnCv'], [StudentMiddleware::class]);
$router->get('/student/saved-jobs', [StudentController::class, 'savedJobs'], [StudentMiddleware::class]);
$router->post('/student/saved-jobs/toggle', [StudentController::class, 'toggleSavedJob'], [StudentMiddleware::class]);
$router->get('/student/applications', [StudentController::class, 'applications'], [StudentMiddleware::class]);
$router->post('/jobs/{id}/apply', [StudentController::class, 'apply'], [StudentMiddleware::class]);

// Company routes
$router->get('/company/dashboard', [CompanyController::class, 'dashboard'], [CompanyMiddleware::class]);
$router->get('/company/profile', [CompanyController::class, 'profile'], [CompanyMiddleware::class]);
$router->post('/company/profile', [CompanyController::class, 'updateProfile'], [CompanyMiddleware::class]);
$router->post('/company/verification', [CompanyController::class, 'requestVerification'], [CompanyMiddleware::class]);
$router->get('/company/jobs', [CompanyController::class, 'jobs'], [CompanyMiddleware::class]);
$router->get('/company/jobs/create', [CompanyController::class, 'createJob'], [CompanyMiddleware::class]);
$router->post('/company/jobs', [CompanyController::class, 'storeJob'], [CompanyMiddleware::class]);
$router->get('/company/jobs/{id}/edit', [CompanyController::class, 'editJob'], [CompanyMiddleware::class]);
$router->post('/company/jobs/{id}/update', [CompanyController::class, 'updateJob'], [CompanyMiddleware::class]);
$router->post('/company/jobs/{id}/toggle-status', [CompanyController::class, 'toggleJobStatus'], [CompanyMiddleware::class]);
$router->post('/company/jobs/{id}/delete', [CompanyController::class, 'deleteJob'], [CompanyMiddleware::class]);
$router->get('/company/applicants', [CompanyController::class, 'applicants'], [CompanyMiddleware::class]);
$router->get('/company/applicants/{id}', [CompanyController::class, 'showApplicant'], [CompanyMiddleware::class]);
$router->post('/company/applicants/{id}/status', [CompanyController::class, 'updateApplicationStatus'], [CompanyMiddleware::class]);
$router->get('/company/applicants/{id}/cv', [CompanyController::class, 'downloadApplicantCv'], [CompanyMiddleware::class]);

// Admin routes
$router->get('/admin/dashboard', [AdminController::class, 'dashboard'], [AdminMiddleware::class]);
$router->get('/admin/verifications', [AdminController::class, 'verifications'], [AdminMiddleware::class]);
$router->post('/admin/verifications/{id}', [AdminController::class, 'updateVerification'], [AdminMiddleware::class]);
$router->get('/admin/users', [AdminController::class, 'users'], [AdminMiddleware::class]);
$router->post('/admin/users/{id}/status', [AdminController::class, 'updateUserStatus'], [AdminMiddleware::class]);
$router->get('/admin/jobs', [AdminController::class, 'jobs'], [AdminMiddleware::class]);
$router->post('/admin/jobs/{id}/status', [AdminController::class, 'updateJobStatus'], [AdminMiddleware::class]);
$router->get('/admin/applications', [AdminController::class, 'applications'], [AdminMiddleware::class]);
$router->get('/admin/categories', [AdminController::class, 'categories'], [AdminMiddleware::class]);
$router->post('/admin/categories', [AdminController::class, 'storeCategory'], [AdminMiddleware::class]);
$router->post('/admin/categories/{id}/update', [AdminController::class, 'updateCategory'], [AdminMiddleware::class]);
$router->post('/admin/categories/{id}/delete', [AdminController::class, 'deleteCategory'], [AdminMiddleware::class]);
$router->get('/admin/notifications', [AdminController::class, 'notifications'], [AdminMiddleware::class]);
$router->post('/admin/notifications', [AdminController::class, 'sendNotification'], [AdminMiddleware::class]);
$router->get('/admin/audit-logs', [AdminController::class, 'auditLogs'], [AdminMiddleware::class]);

// Local-only UI preview routes (disabled automatically in production)
if (ks_config('app', 'env', 'local') !== 'production') {
    $router->get('/preview', [PreviewController::class, 'index']);
    $router->get('/preview/home', [PreviewController::class, 'home']);
    $router->get('/preview/jobs', [PreviewController::class, 'jobs']);
    $router->get('/preview/job-detail', [PreviewController::class, 'jobDetail']);
    $router->get('/preview/student', [PreviewController::class, 'studentDashboard']);
    $router->get('/preview/company', [PreviewController::class, 'companyDashboard']);
    $router->get('/preview/admin', [PreviewController::class, 'adminDashboard']);
}
