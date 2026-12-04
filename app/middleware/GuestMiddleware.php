<?php
namespace App\Middleware;

class GuestMiddleware
{
    public function handle(): bool
    {
        $user = auth_user();
        if ($user !== null) {
            $dest = match ($user['role'] ?? '') {
                'student' => '/student/dashboard',
                'company' => '/company/dashboard',
                'admin' => '/admin/dashboard',
                default => '/',
            };
            header('Location: ' . url($dest));
            return false;
        }
        return true;
    }
}
