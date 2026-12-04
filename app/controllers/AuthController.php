<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Mailer;
use App\Core\Security;
use App\Core\Validator;
use App\Models\AuditLog;
use App\Models\CompanyProfile;
use App\Models\Notification;
use App\Models\PasswordReset;
use App\Models\StudentProfile;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login', [
            'pageTitle' => 'Login',
        ]);
    }

    public function login(): void
    {
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        $v = (new Validator())
            ->required('email', $email, 'Email')
            ->email('email', $email, 'Email')
            ->required('password', $password, 'Kata sandi');

        if ($v->fails()) {
            $this->redirectWithErrors('/login', $v->errors(), ['email' => $email]);
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            AuditLog::record(null, 'auth.login_failed', 'user', null, ['email' => $email]);
            $this->redirectWithErrors('/login', ['Email atau kata sandi salah.'], ['email' => $email]);
        }

        if ($user['status'] !== 'active') {
            AuditLog::record((int) $user['id'], 'auth.login_blocked_inactive', 'user', (int) $user['id']);
            $this->redirectWithErrors('/login', ['Akun Anda saat ini tidak aktif atau dinonaktifkan. Hubungi administrator.'], ['email' => $email]);
        }

        Security::regenerateSession();
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'status' => $user['status'],
        ];

        $userModel->updateLastLogin((int) $user['id']);
        AuditLog::record((int) $user['id'], 'auth.login_success', 'user', (int) $user['id']);

        flash('success', 'Selamat datang kembali, ' . $user['name'] . '.');
        $this->redirect(match ($user['role']) {
            'student' => '/student/dashboard',
            'company' => '/company/dashboard',
            'admin' => '/admin/dashboard',
            default => '/',
        });
    }

    public function showRegisterStudent(): void
    {
        $this->render('auth/register_student', [
            'pageTitle' => 'Daftar Mahasiswa',
        ]);
    }

    public function registerStudent(): void
    {
        $input = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => mb_strtolower(trim((string) ($_POST['email'] ?? ''))),
            'university' => trim((string) ($_POST['university'] ?? '')),
            'major' => trim((string) ($_POST['major'] ?? '')),
            'semester' => trim((string) ($_POST['semester'] ?? '1')),
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirmation' => (string) ($_POST['password_confirmation'] ?? ''),
        ];

        $v = (new Validator())
            ->required('name', $input['name'], 'Nama lengkap')
            ->maxLength('name', $input['name'], 120, 'Nama lengkap')
            ->required('email', $input['email'], 'Email')
            ->email('email', $input['email'], 'Email')
            ->required('university', $input['university'], 'Universitas')
            ->required('major', $input['major'], 'Program studi')
            ->integerRange('semester', $input['semester'], 1, 14, 'Semester')
            ->required('password', $input['password'], 'Kata sandi')
            ->minLength('password', $input['password'], 8, 'Kata sandi');

        if ($input['password'] !== $input['password_confirmation']) {
            $v->addError('password_confirmation', 'Konfirmasi kata sandi tidak cocok.');
        }

        $userModel = new User();
        if ($input['email'] !== '' && $userModel->findByEmail($input['email'])) {
            $v->addError('email', 'Email tersebut sudah terdaftar.');
        }

        if ($v->fails()) {
            unset($input['password'], $input['password_confirmation']);
            $this->redirectWithErrors('/register/student', $v->errors(), $input);
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $userId = $userModel->create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'role' => 'student',
                'status' => 'active',
            ]);

            (new StudentProfile($pdo))->createForUser($userId, $input);
            (new Notification($pdo))->create(
                $userId,
                'Akun Mahasiswa Aktif',
                'Lengkapi jadwal tersedia, keterampilan, dan unggah CV PDF di menu Profil agar mendapat rekomendasi pekerjaan yang akurat.',
                'info',
                '/student/profile'
            );
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            ks_log_error('Student registration error', ['error' => $e->getMessage()]);
            $this->redirectWithErrors('/register/student', ['Gagal membuat akun mahasiswa. Silakan coba lagi.'], $input);
        }

        AuditLog::record($userId, 'auth.register_student', 'user', $userId, ['email' => $input['email']]);

        Security::regenerateSession();
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $input['name'],
            'email' => $input['email'],
            'role' => 'student',
            'status' => 'active',
        ];

        flash('success', 'Registrasi berhasil! Lengkapi jadwal dan CV kamu sekarang.');
        $this->redirect('/student/dashboard');
    }

    public function showRegisterCompany(): void
    {
        $this->render('auth/register_company', [
            'pageTitle' => 'Daftar Perusahaan / UMKM',
        ]);
    }

    public function registerCompany(): void
    {
        $input = [
            'company_name' => trim((string) ($_POST['company_name'] ?? '')),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'city' => trim((string) ($_POST['city'] ?? '')),
            'email' => mb_strtolower(trim((string) ($_POST['email'] ?? ''))),
            'contact_phone' => trim((string) ($_POST['contact_phone'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirmation' => (string) ($_POST['password_confirmation'] ?? ''),
        ];

        $v = (new Validator())
            ->required('company_name', $input['company_name'], 'Nama perusahaan')
            ->required('name', $input['name'], 'Nama PIC / HR')
            ->required('city', $input['city'], 'Kota')
            ->required('email', $input['email'], 'Email perusahaan')
            ->email('email', $input['email'], 'Email perusahaan')
            ->required('contact_phone', $input['contact_phone'], 'Nomor telepon')
            ->required('password', $input['password'], 'Kata sandi')
            ->minLength('password', $input['password'], 8, 'Kata sandi');

        if ($input['password'] !== $input['password_confirmation']) {
            $v->addError('password_confirmation', 'Konfirmasi kata sandi tidak cocok.');
        }

        $userModel = new User();
        if ($input['email'] !== '' && $userModel->findByEmail($input['email'])) {
            $v->addError('email', 'Email tersebut sudah terdaftar.');
        }

        if ($v->fails()) {
            unset($input['password'], $input['password_confirmation']);
            $this->redirectWithErrors('/register/company', $v->errors(), $input);
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $userId = $userModel->create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'role' => 'company',
                'status' => 'active',
            ]);

            (new CompanyProfile($pdo))->createForUser($userId, [
                'company_name' => $input['company_name'],
                'city' => $input['city'],
                'contact_email' => $input['email'],
                'contact_phone' => $input['contact_phone'],
            ]);

            (new Notification($pdo))->create(
                $userId,
                'Selamat Datang di Portal Perusahaan KerjaSela',
                'Lengkapi profil perusahaan dan ajukan verifikasi agar kandidat lebih yakin melamar lowongan Anda.',
                'info',
                '/company/profile'
            );
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            ks_log_error('Company registration error', ['error' => $e->getMessage()]);
            $this->redirectWithErrors('/register/company', ['Gagal mendaftarkan akun perusahaan. Silakan coba lagi.'], $input);
        }

        AuditLog::record($userId, 'auth.register_company', 'user', $userId, ['company' => $input['company_name']]);

        Security::regenerateSession();
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $input['name'],
            'email' => $input['email'],
            'role' => 'company',
            'status' => 'active',
        ];

        flash('success', 'Akun perusahaan berhasil dibuat. Silakan lengkapi profil dan pasang lowongan pertama Anda.');
        $this->redirect('/company/dashboard');
    }

    public function logout(): void
    {
        $user = auth_user();
        if ($user) {
            AuditLog::record((int) $user['id'], 'auth.logout', 'user', (int) $user['id']);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        Security::startSession();
        flash('info', 'Anda telah keluar dari akun.');
        $this->redirect('/login');
    }

    public function showForgotPassword(): void
    {
        $this->render('auth/forgot_password', [
            'pageTitle' => 'Lupa Kata Sandi',
            'mailEnabled' => Mailer::isEnabled(),
        ]);
    }

    public function sendResetLink(): void
    {
        if (!Mailer::isEnabled()) {
            $this->redirectWithErrors('/forgot-password', ['Pengiriman email reset kata sandi belum diaktifkan pada server ini.']);
        }

        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $v = (new Validator())->required('email', $email, 'Email')->email('email', $email, 'Email');
        if ($v->fails()) {
            $this->redirectWithErrors('/forgot-password', $v->errors());
        }

        $user = (new User())->findByEmail($email);
        if ($user && $user['status'] === 'active') {
            $token = (new PasswordReset())->createToken($email);
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $resetLink = $scheme . '://' . $host . url('/reset-password?token=' . urlencode($token));

            $body = '<p>Halo ' . e($user['name']) . ',</p>'
                . '<p>Kami menerima permintaan reset kata sandi akun KerjaSela Anda. Klik tautan berikut (berlaku 60 menit):</p>'
                . '<p><a href="' . e($resetLink) . '">' . e($resetLink) . '</a></p>'
                . '<p>Jika Anda tidak meminta reset, abaikan email ini.</p>';

            Mailer::send($email, 'Reset Kata Sandi KerjaSela', $body);
            AuditLog::record((int) $user['id'], 'auth.password_reset_requested', 'user', (int) $user['id']);
        }

        flash('success', 'Jika email terdaftar dan aktif, tautan reset kata sandi telah dikirim.');
        $this->redirect('/forgot-password');
    }

    public function showResetPassword(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        $record = $token !== '' ? (new PasswordReset())->findValidToken($token) : null;
        if (!$record) {
            flash('error', 'Token reset kata sandi tidak valid atau telah kedaluwarsa.');
            $this->redirect('/login');
        }

        $this->render('auth/reset_password', [
            'pageTitle' => 'Atur Ulang Kata Sandi',
            'token' => $token,
        ]);
    }

    public function resetPassword(): void
    {
        $token = trim((string) ($_POST['token'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');

        $resetModel = new PasswordReset();
        $record = $token !== '' ? $resetModel->findValidToken($token) : null;
        if (!$record) {
            flash('error', 'Token reset kata sandi tidak valid atau telah kedaluwarsa.');
            $this->redirect('/login');
        }

        $v = (new Validator())
            ->required('password', $password, 'Kata sandi baru')
            ->minLength('password', $password, 8, 'Kata sandi baru');
        if ($password !== $confirm) {
            $v->addError('password_confirmation', 'Konfirmasi kata sandi tidak cocok.');
        }
        if ($v->fails()) {
            $this->redirectWithErrors('/reset-password?token=' . urlencode($token), $v->errors());
        }

        $userModel = new User();
        $user = $userModel->findByEmail($record['email']);
        if ($user) {
            $userModel->updatePassword((int) $user['id'], $password);
            $resetModel->markUsed((int) $record['id']);
            AuditLog::record((int) $user['id'], 'auth.password_reset_completed', 'user', (int) $user['id']);
        }

        flash('success', 'Kata sandi berhasil diperbarui. Silakan masuk.');
        $this->redirect('/login');
    }
}
