<?php
namespace App\Middleware;

use App\Models\User;

class AuthMiddleware
{
    public function handle(): bool
    {
        $sessionUser = auth_user();
        if ($sessionUser === null || empty($sessionUser['id'])) {
            flash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
            header('Location: ' . url('/login'));
            return false;
        }

        // Verify user is still active in database
        $userModel = new User();
        $fresh = $userModel->findById((int) $sessionUser['id']);
        if (!$fresh || ($fresh['status'] ?? '') !== 'active') {
            unset($_SESSION['user']);
            flash('error', 'Akun Anda tidak aktif atau telah dinonaktifkan oleh administrator.');
            header('Location: ' . url('/login'));
            return false;
        }

        $_SESSION['user'] = [
            'id' => (int) $fresh['id'],
            'name' => $fresh['name'],
            'email' => $fresh['email'],
            'role' => $fresh['role'],
            'status' => $fresh['status'],
        ];

        return true;
    }
}
