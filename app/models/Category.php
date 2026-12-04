<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Security;

class Category extends Model
{
    public function activeWithJobCounts(): array
    {
        $stmt = $this->db->query(
            'SELECT c.*, COUNT(j.id) AS job_count
             FROM categories c
             LEFT JOIN jobs j ON j.category_id = c.id
               AND j.status = "active"
               AND (j.deadline IS NULL OR j.deadline >= CURDATE())
             WHERE c.is_active = 1
             GROUP BY c.id
             ORDER BY job_count DESC, c.name ASC'
        );
        return $stmt->fetchAll();
    }

    public function allActive(): array
    {
        $stmt = $this->db->query('SELECT * FROM categories WHERE is_active = 1 ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    public function allWithCounts(): array
    {
        $stmt = $this->db->query(
            'SELECT c.*, COUNT(j.id) AS total_jobs
             FROM categories c
             LEFT JOIN jobs j ON j.category_id = c.id
             GROUP BY c.id
             ORDER BY c.name ASC'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $slug = Security::slugify((string) $data['name']);
        $stmt = $this->db->prepare(
            'INSERT INTO categories (name, slug, icon, description, is_active)
             VALUES (:name, :slug, :icon, :description, :is_active)'
        );
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'slug' => $slug . '-' . substr(bin2hex(random_bytes(2)), 0, 4),
            'icon' => trim((string) ($data['icon'] ?: 'bi-briefcase')),
            'description' => trim((string) ($data['description'] ?? '')),
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE categories
             SET name = :name, icon = :icon, description = :description, is_active = :is_active
             WHERE id = :id'
        );
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'icon' => trim((string) ($data['icon'] ?: 'bi-briefcase')),
            'description' => trim((string) ($data['description'] ?? '')),
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'id' => $id,
        ]);
    }

    public function countJobsUsing(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM jobs WHERE category_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
