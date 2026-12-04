<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index(): void
    {
        $user = auth_user();
        $notifModel = new Notification();
        $notifications = $notifModel->forUser((int) $user['id'], 50);
        $unread = $notifModel->countUnread((int) $user['id']);

        $this->render('notifications/index', [
            'pageTitle' => 'Notifikasi',
            'pageSubtitle' => 'Pemberitahuan lamaran, verifikasi, dan aktivitas akun',
            'activeMenu' => 'notifications',
            'unreadNotifications' => $unread,
            'notifications' => $notifications,
        ], 'dashboard');
    }

    public function markRead(string $id): void
    {
        $user = auth_user();
        (new Notification())->markAsRead((int) $id, (int) $user['id']);
        $redirect = trim((string) ($_POST['redirect_to'] ?? '/notifications'));
        if (!str_starts_with($redirect, '/')) {
            $redirect = '/notifications';
        }
        $this->redirect($redirect);
    }

    public function markAllRead(): void
    {
        $user = auth_user();
        (new Notification())->markAllRead((int) $user['id']);
        flash('success', 'Semua notifikasi ditandai telah dibaca.');
        $this->redirect('/notifications');
    }
}
