<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Security;

class Job extends Model
{
    public function latestActive(int $limit = 6): array
    {
        $stmt = $this->db->prepare(
            'SELECT j.*, cp.company_name, cp.logo_path, cp.verification_status, c.name AS category_name
             FROM jobs j
             JOIN company_profiles cp ON cp.id = j.company_id
             JOIN users u ON u.id = cp.user_id AND u.status = "active"
             JOIN categories c ON c.id = j.category_id
             WHERE j.status = "active"
               AND (j.deadline IS NULL OR j.deadline >= CURDATE())
             ORDER BY j.created_at DESC
             LIMIT ' . max(1, min(50, $limit))
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function searchPublic(array $filters, int $page = 1, int $perPage = 9): array
    {
        $where = ' WHERE j.status = "active" AND u.status = "active" AND (j.deadline IS NULL OR j.deadline >= CURDATE())';
        $params = [];

        if (!empty($filters['q'])) {
            $like = '%' . trim((string) $filters['q']) . '%';
            $where .= ' AND (j.title LIKE :q1 OR j.description LIKE :q2 OR cp.company_name LIKE :q3 OR EXISTS (SELECT 1 FROM job_skills js WHERE js.job_id = j.id AND js.skill_name LIKE :q4))';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
        }
        if (!empty($filters['location'])) {
            $where .= ' AND (j.location LIKE :loc1 OR j.work_mode = "remote")';
            $params['loc1'] = '%' . trim((string) $filters['location']) . '%';
        }
        if (!empty($filters['category'])) {
            $where .= ' AND c.slug = :category';
            $params['category'] = trim((string) $filters['category']);
        }
        if (!empty($filters['job_type'])) {
            $where .= ' AND j.job_type = :job_type';
            $params['job_type'] = trim((string) $filters['job_type']);
        }
        if (!empty($filters['schedule'])) {
            $schedLike = '%' . trim((string) $filters['schedule']) . '%';
            $where .= ' AND (j.schedule_summary LIKE :sched1 OR j.schedule_days LIKE :sched2 OR j.schedule_shifts LIKE :sched3)';
            $params['sched1'] = $schedLike;
            $params['sched2'] = $schedLike;
            $params['sched3'] = $schedLike;
        }
        if (!empty($filters['salary_min']) && is_numeric($filters['salary_min'])) {
            $minSal = (int) $filters['salary_min'];
            $where .= ' AND (COALESCE(j.salary_max, j.salary_min, 0) >= :salary_min)';
            $params['salary_min'] = $minSal;
        }

        $baseJoin = ' FROM jobs j
                      JOIN company_profiles cp ON cp.id = j.company_id
                      JOIN users u ON u.id = cp.user_id
                      JOIN categories c ON c.id = j.category_id';

        $countStmt = $this->db->prepare('SELECT COUNT(*) ' . $baseJoin . $where);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT j.*, cp.company_name, cp.logo_path, cp.verification_status, c.name AS category_name, c.slug AS category_slug '
            . $baseJoin . $where . ' ORDER BY j.created_at DESC LIMIT ' . (int) $perPage . ' OFFSET ' . (int) $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'items' => $stmt->fetchAll(),
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $perPage,
                'total_pages' => $totalPages,
            ],
        ];
    }

    public function findDetailById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT j.*,
                    cp.user_id AS company_user_id,
                    cp.company_name,
                    cp.industry,
                    cp.company_size,
                    cp.address AS company_address,
                    cp.city AS company_city,
                    cp.description AS company_description,
                    cp.website,
                    cp.logo_path,
                    cp.verification_status,
                    c.name AS category_name,
                    c.slug AS category_slug
             FROM jobs j
             JOIN company_profiles cp ON cp.id = j.company_id
             JOIN categories c ON c.id = j.category_id
             WHERE j.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getSkills(int $jobId): array
    {
        $stmt = $this->db->prepare('SELECT skill_name FROM job_skills WHERE job_id = :job_id ORDER BY id ASC');
        $stmt->execute(['job_id' => $jobId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function incrementViews(int $jobId): void
    {
        $stmt = $this->db->prepare('UPDATE jobs SET views_count = views_count + 1 WHERE id = :id');
        $stmt->execute(['id' => $jobId]);
    }

    public function forCompany(int $companyId): array
    {
        $stmt = $this->db->prepare(
            'SELECT j.*, c.name AS category_name,
                    (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicant_count
             FROM jobs j
             JOIN categories c ON c.id = j.category_id
             WHERE j.company_id = :company_id
             ORDER BY j.created_at DESC'
        );
        $stmt->execute(['company_id' => $companyId]);
        return $stmt->fetchAll();
    }

    public function create(int $companyId, array $data, array $skills): int
    {
        $slug = Security::slugify((string) $data['title']) . '-' . substr(bin2hex(random_bytes(3)), 0, 6);
        $stmt = $this->db->prepare(
            'INSERT INTO jobs (company_id, category_id, title, slug, job_type, work_mode, location, schedule_days, schedule_shifts, schedule_summary, hours_per_week, salary_min, salary_max, salary_period, is_salary_negotiable, description, responsibilities, requirements, quota, deadline, status)
             VALUES (:company_id, :category_id, :title, :slug, :job_type, :work_mode, :location, :schedule_days, :schedule_shifts, :schedule_summary, :hours_per_week, :salary_min, :salary_max, :salary_period, :is_salary_negotiable, :description, :responsibilities, :requirements, :quota, :deadline, :status)'
        );
        $stmt->execute([
            'company_id' => $companyId,
            'category_id' => (int) $data['category_id'],
            'title' => trim((string) $data['title']),
            'slug' => $slug,
            'job_type' => $data['job_type'],
            'work_mode' => $data['work_mode'],
            'location' => trim((string) $data['location']),
            'schedule_days' => json_encode($data['schedule_days'] ?? [], JSON_UNESCAPED_UNICODE),
            'schedule_shifts' => json_encode($data['schedule_shifts'] ?? [], JSON_UNESCAPED_UNICODE),
            'schedule_summary' => trim((string) $data['schedule_summary']),
            'hours_per_week' => $data['hours_per_week'] !== '' && $data['hours_per_week'] !== null ? (int) $data['hours_per_week'] : null,
            'salary_min' => $data['salary_min'] !== '' && $data['salary_min'] !== null ? (int) $data['salary_min'] : null,
            'salary_max' => $data['salary_max'] !== '' && $data['salary_max'] !== null ? (int) $data['salary_max'] : null,
            'salary_period' => $data['salary_period'] ?? 'month',
            'is_salary_negotiable' => !empty($data['is_salary_negotiable']) ? 1 : 0,
            'description' => trim((string) $data['description']),
            'responsibilities' => trim((string) $data['responsibilities']),
            'requirements' => trim((string) $data['requirements']),
            'quota' => max(1, (int) ($data['quota'] ?? 1)),
            'deadline' => !empty($data['deadline']) ? $data['deadline'] : null,
            'status' => $data['status'] ?? 'active',
        ]);
        $jobId = (int) $this->db->lastInsertId();
        $this->syncSkills($jobId, $skills);
        return $jobId;
    }

    public function updateForCompany(int $jobId, int $companyId, array $data, array $skills): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE jobs
             SET category_id = :category_id,
                 title = :title,
                 job_type = :job_type,
                 work_mode = :work_mode,
                 location = :location,
                 schedule_days = :schedule_days,
                 schedule_shifts = :schedule_shifts,
                 schedule_summary = :schedule_summary,
                 hours_per_week = :hours_per_week,
                 salary_min = :salary_min,
                 salary_max = :salary_max,
                 salary_period = :salary_period,
                 is_salary_negotiable = :is_salary_negotiable,
                 description = :description,
                 responsibilities = :responsibilities,
                 requirements = :requirements,
                 quota = :quota,
                 deadline = :deadline,
                 status = :status
             WHERE id = :id AND company_id = :company_id'
        );
        $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'title' => trim((string) $data['title']),
            'job_type' => $data['job_type'],
            'work_mode' => $data['work_mode'],
            'location' => trim((string) $data['location']),
            'schedule_days' => json_encode($data['schedule_days'] ?? [], JSON_UNESCAPED_UNICODE),
            'schedule_shifts' => json_encode($data['schedule_shifts'] ?? [], JSON_UNESCAPED_UNICODE),
            'schedule_summary' => trim((string) $data['schedule_summary']),
            'hours_per_week' => $data['hours_per_week'] !== '' && $data['hours_per_week'] !== null ? (int) $data['hours_per_week'] : null,
            'salary_min' => $data['salary_min'] !== '' && $data['salary_min'] !== null ? (int) $data['salary_min'] : null,
            'salary_max' => $data['salary_max'] !== '' && $data['salary_max'] !== null ? (int) $data['salary_max'] : null,
            'salary_period' => $data['salary_period'] ?? 'month',
            'is_salary_negotiable' => !empty($data['is_salary_negotiable']) ? 1 : 0,
            'description' => trim((string) $data['description']),
            'responsibilities' => trim((string) $data['responsibilities']),
            'requirements' => trim((string) $data['requirements']),
            'quota' => max(1, (int) ($data['quota'] ?? 1)),
            'deadline' => !empty($data['deadline']) ? $data['deadline'] : null,
            'status' => $data['status'] ?? 'active',
            'id' => $jobId,
            'company_id' => $companyId,
        ]);
        $this->syncSkills($jobId, $skills);
        return true;
    }

    public function updateStatusForCompany(int $jobId, int $companyId, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE jobs SET status = :status WHERE id = :id AND company_id = :company_id AND status != "suspended"');
        $stmt->execute(['status' => $status, 'id' => $jobId, 'company_id' => $companyId]);
    }

    public function deleteForCompany(int $jobId, int $companyId): void
    {
        $stmt = $this->db->prepare('DELETE FROM jobs WHERE id = :id AND company_id = :company_id');
        $stmt->execute(['id' => $jobId, 'company_id' => $companyId]);
    }

    public function updateStatusAdmin(int $jobId, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE jobs SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $jobId]);
    }

    public function allForAdmin(string $status = '', string $search = ''): array
    {
        $sql = 'SELECT j.*, cp.company_name, c.name AS category_name,
                       (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicant_count
                FROM jobs j
                JOIN company_profiles cp ON cp.id = j.company_id
                JOIN categories c ON c.id = j.category_id
                WHERE 1=1';
        $params = [];
        if ($status !== '') {
            $sql .= ' AND j.status = :status';
            $params['status'] = $status;
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql .= ' AND (j.title LIKE :q1 OR cp.company_name LIKE :q2 OR j.location LIKE :q3)';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }
        $sql .= ' ORDER BY j.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function activeForRecommendations(int $limit = 40): array
    {
        $stmt = $this->db->prepare(
            'SELECT j.*, cp.company_name, cp.logo_path, cp.verification_status, c.name AS category_name
             FROM jobs j
             JOIN company_profiles cp ON cp.id = j.company_id
             JOIN users u ON u.id = cp.user_id AND u.status = "active"
             JOIN categories c ON c.id = j.category_id
             WHERE j.status = "active" AND (j.deadline IS NULL OR j.deadline >= CURDATE())
             ORDER BY j.created_at DESC
             LIMIT ' . max(1, min(100, $limit))
        );
        $stmt->execute();
        $jobs = $stmt->fetchAll();
        foreach ($jobs as &$job) {
            $job['skills'] = $this->getSkills((int) $job['id']);
        }
        return $jobs;
    }

    public function countActive(): int
    {
        return (int) $this->db->query(
            'SELECT COUNT(*) FROM jobs WHERE status = "active" AND (deadline IS NULL OR deadline >= CURDATE())'
        )->fetchColumn();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM jobs')->fetchColumn();
    }

    public function countByType(): array
    {
        $stmt = $this->db->query('SELECT job_type, COUNT(*) AS total FROM jobs GROUP BY job_type');
        $out = ['part-time' => 0, 'internship' => 0, 'freelance' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $out[$row['job_type']] = (int) $row['total'];
        }
        return $out;
    }

    private function syncSkills(int $jobId, array $skills): void
    {
        $del = $this->db->prepare('DELETE FROM job_skills WHERE job_id = :job_id');
        $del->execute(['job_id' => $jobId]);

        $ins = $this->db->prepare('INSERT IGNORE INTO job_skills (job_id, skill_name) VALUES (:job_id, :skill_name)');
        foreach ($skills as $skill) {
            $clean = trim((string) $skill);
            if ($clean !== '') {
                $ins->execute(['job_id' => $jobId, 'skill_name' => mb_substr($clean, 0, 80)]);
            }
        }
    }
}
