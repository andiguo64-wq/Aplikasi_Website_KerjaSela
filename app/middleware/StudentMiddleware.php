<?php
namespace App\Middleware;

class StudentMiddleware
{
    public function handle(): bool
    {
        if (!(new AuthMiddleware())->handle()) {
            return false;
        }
        if (!is_role('student')) {
            http_response_code(403);
            flash('error', 'Akses ditolak. Halaman ini khusus untuk akun Mahasiswa.');
            header('Location: ' . url('/'));
            return false;
        }
        return true;
    }
}
