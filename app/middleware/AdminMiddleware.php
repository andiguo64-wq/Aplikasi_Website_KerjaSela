<?php
namespace App\Middleware;

class AdminMiddleware
{
    public function handle(): bool
    {
        if (!(new AuthMiddleware())->handle()) {
            return false;
        }
        if (!is_role('admin')) {
            http_response_code(403);
            flash('error', 'Akses ditolak. Halaman ini khusus untuk Administrator.');
            header('Location: ' . url('/'));
            return false;
        }
        return true;
    }
}
