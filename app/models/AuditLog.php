<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Security;

class AuditLog extends Model
{
    public static function record(?int $actorUserId, string $action, ?string $targetType = null, ?int $targetId = null, array $details = []): void
    {
        try {
            $model = new self();
            $stmt = $model->db->prepare(
                'INSERT INTO audit_logs (actor_user_id, action, target_type, target_id, details, ip_address, user_agent)
                 VALUES (:actor, :action, :target_type, :target_id, :details, :ip, :ua)'
            );
            $stmt->execute([
                'actor' => $actorUserId,
                'action' => $action,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'details' => $details !== [] ? json_encode($details, JSON_UNESCAPED_UNICODE) : null,
                'ip' => Security::clientIp(),
                'ua' => Security::userAgent(),
            ]);
        } catch (\Throwable $e) {
            ks_log_error('Failed writing audit log', ['action' => $action, 'error' => $e->getMessage()]);
        }
    }

    public function recent(int $limit = 50, string $actionFilter = ''): array
    {
        $sql = 'SELECT a.*, u.name AS actor_name, u.email AS actor_email, u.role AS actor_role
                FROM audit_logs a
                LEFT JOIN users u ON u.id = a.actor_user_id
                WHERE 1=1';
        $params = [];
        if ($actionFilter !== '') {
            $sql .= ' AND a.action LIKE :action';
            $params['action'] = '%' . $actionFilter . '%';
        }
        $sql .= ' ORDER BY a.created_at DESC, a.id DESC LIMIT ' . max(1, min(200, $limit));
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
