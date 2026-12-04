<?php
namespace App\Middleware;

class CompanyMiddleware
{
    public function handle(): bool
    {
        if (!(new AuthMiddleware())->handle()) {
            return false;
        }
        if (!is_role('company')) {
            http_response_code(403);
            flash('error', 'Akses ditolak. Halaman ini khusus untuk akun Perusahaan / UMKM.');
            header('Location: ' . url('/'));
            return false;
        }
        return true;
    }
}
