<?php
namespace App\Models;

use App\Core\Model;

class Notification extends Model
{
    public function create(int $userId, string $title, string $message, string $type = 'info', ?string $linkUrl = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO notifications (user_id, title, message, type, link_url)
             VALUES (:user_id, :title, :message, :type, :link_url)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link_url' => $linkUrl,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function forUser(int $userId, int $limit = 40): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC, id DESC LIMIT ' . max(1, min(100, $limit))
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function countUnread(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND is_read = 0');
        $stmt->execute(['user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public function markAsRead(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function markAllRead(int $userId): void
    {
        $stmt = $this->db->prepare('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = :user_id AND is_read = 0');
        $stmt->execute(['user_id' => $userId]);
    }

    public function recentAll(int $limit = 40): array
    {
        $stmt = $this->db->prepare(
            'SELECT n.*, u.name AS user_name, u.email AS user_email, u.role AS user_role
             FROM notifications n
             JOIN users u ON u.id = n.user_id
             ORDER BY n.created_at DESC, n.id DESC
             LIMIT ' . max(1, min(100, $limit))
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
