<?php
namespace App\Models;

use App\Core\Model;

class SavedJob extends Model
{
    public function savedIdsForStudent(int $studentId): array
    {
        $stmt = $this->db->prepare('SELECT job_id FROM saved_jobs WHERE student_id = :student_id');
        $stmt->execute(['student_id' => $studentId]);
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function isSaved(int $studentId, int $jobId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM saved_jobs WHERE student_id = :student_id AND job_id = :job_id LIMIT 1');
        $stmt->execute(['student_id' => $studentId, 'job_id' => $jobId]);
        return (bool) $stmt->fetchColumn();
    }

    public function toggle(int $studentId, int $jobId): bool
    {
        if ($this->isSaved($studentId, $jobId)) {
            $del = $this->db->prepare('DELETE FROM saved_jobs WHERE student_id = :student_id AND job_id = :job_id');
            $del->execute(['student_id' => $studentId, 'job_id' => $jobId]);
            return false;
        }
        $ins = $this->db->prepare('INSERT IGNORE INTO saved_jobs (student_id, job_id) VALUES (:student_id, :job_id)');
        $ins->execute(['student_id' => $studentId, 'job_id' => $jobId]);
        return true;
    }

    public function listForStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(
            'SELECT j.*, cp.company_name, cp.logo_path, cp.verification_status, c.name AS category_name, sj.created_at AS saved_at
             FROM saved_jobs sj
             JOIN jobs j ON j.id = sj.job_id
             JOIN company_profiles cp ON cp.id = j.company_id
             JOIN categories c ON c.id = j.category_id
             WHERE sj.student_id = :student_id
             ORDER BY sj.created_at DESC'
        );
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function countForStudent(int $studentId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM saved_jobs WHERE student_id = :student_id');
        $stmt->execute(['student_id' => $studentId]);
        return (int) $stmt->fetchColumn();
    }
}
