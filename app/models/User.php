<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => mb_strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password_hash, role, status)
             VALUES (:name, :email, :password_hash, :role, :status)'
        );
        $stmt->execute([
            'name' => trim($data['name']),
            'email' => mb_strtolower(trim($data['email'])),
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
            'status' => $data['status'] ?? 'active',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateLastLogin(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function updateBasic(int $id, string $name): void
    {
        $stmt = $this->db->prepare('UPDATE users SET name = :name WHERE id = :id');
        $stmt->execute(['name' => trim($name), 'id' => $id]);
    }

    public function updatePassword(int $id, string $newPassword): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $stmt->execute([
            'hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $id,
        ]);
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE users SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function listAll(?string $role = null, ?string $status = null, string $search = ''): array
    {
        $sql = 'SELECT u.*,
                       sp.university, sp.major,
                       cp.company_name, cp.verification_status
                FROM users u
                LEFT JOIN student_profiles sp ON sp.user_id = u.id
                LEFT JOIN company_profiles cp ON cp.user_id = u.id
                WHERE 1=1';
        $params = [];

        if ($role !== null && $role !== '') {
            $sql .= ' AND u.role = :role';
            $params['role'] = $role;
        }
        if ($status !== null && $status !== '') {
            $sql .= ' AND u.status = :status';
            $params['status'] = $status;
        }
        if ($search !== '') {
            $sql .= ' AND (u.name LIKE :q1 OR u.email LIKE :q2 OR sp.university LIKE :q3 OR cp.company_name LIKE :q4)';
            $like = '%' . $search . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
        }

        $sql .= ' ORDER BY u.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countByRole(): array
    {
        $stmt = $this->db->query('SELECT role, COUNT(*) AS total FROM users GROUP BY role');
        $counts = ['student' => 0, 'company' => 0, 'admin' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['role']] = (int) $row['total'];
        }
        return $counts;
    }

    public function listActiveIds(?string $role = null): array
    {
        $sql = 'SELECT id FROM users WHERE status = "active"';
        $params = [];
        if ($role !== null && $role !== '') {
            $sql .= ' AND role = :role';
            $params['role'] = $role;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }
}
