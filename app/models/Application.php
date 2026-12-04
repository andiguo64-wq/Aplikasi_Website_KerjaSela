<?php
namespace App\Models;

use App\Core\Model;

class Application extends Model
{
    public function findByJobAndStudent(int $jobId, int $studentId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM applications WHERE job_id = :job_id AND student_id = :student_id LIMIT 1');
        $stmt->execute(['job_id' => $jobId, 'student_id' => $studentId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByIdWithContext(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*,
                    j.title AS job_title, j.company_id, j.job_type, j.location AS job_location,
                    cp.company_name, cp.user_id AS company_user_id,
                    u.name AS student_name, u.email AS student_email,
                    sp.university, sp.major, sp.semester, sp.skills, sp.available_schedule, sp.phone AS student_phone, sp.location AS student_location
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             JOIN company_profiles cp ON cp.id = j.company_id
             JOIN users u ON u.id = a.student_id
             LEFT JOIN student_profiles sp ON sp.user_id = u.id
             WHERE a.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO applications (job_id, student_id, cover_letter, cv_snapshot_path, cv_snapshot_name, status)
             VALUES (:job_id, :student_id, :cover_letter, :cv_path, :cv_name, "pending")'
        );
        $stmt->execute([
            'job_id' => (int) $data['job_id'],
            'student_id' => (int) $data['student_id'],
            'cover_letter' => trim((string) $data['cover_letter']),
            'cv_path' => $data['cv_snapshot_path'],
            'cv_name' => $data['cv_snapshot_name'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function forStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, j.title AS job_title, j.job_type, j.location, j.schedule_summary,
                    cp.company_name, cp.logo_path, cp.verification_status
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             JOIN company_profiles cp ON cp.id = j.company_id
             WHERE a.student_id = :student_id
             ORDER BY a.created_at DESC'
        );
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function statsForStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(
            'SELECT status, COUNT(*) AS total FROM applications WHERE student_id = :student_id GROUP BY status'
        );
        $stmt->execute(['student_id' => $studentId]);
        $stats = ['total' => 0, 'pending' => 0, 'reviewed' => 0, 'accepted' => 0, 'rejected' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $stats[$row['status']] = (int) $row['total'];
            $stats['total'] += (int) $row['total'];
        }
        return $stats;
    }

    public function forCompany(int $companyId, ?int $jobId = null, ?string $status = null): array
    {
        $sql = 'SELECT a.*, j.title AS job_title, j.job_type,
                       u.name AS student_name, u.email AS student_email,
                       sp.university, sp.major, sp.semester, sp.skills, sp.available_schedule
                FROM applications a
                JOIN jobs j ON j.id = a.job_id
                JOIN users u ON u.id = a.student_id
                LEFT JOIN student_profiles sp ON sp.user_id = u.id
                WHERE j.company_id = :company_id';
        $params = ['company_id' => $companyId];

        if ($jobId !== null && $jobId > 0) {
            $sql .= ' AND a.job_id = :job_id';
            $params['job_id'] = $jobId;
        }
        if ($status !== null && $status !== '') {
            $sql .= ' AND a.status = :status';
            $params['status'] = $status;
        }
        $sql .= ' ORDER BY a.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function statsForCompany(int $companyId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.status, COUNT(*) AS total
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             WHERE j.company_id = :company_id
             GROUP BY a.status'
        );
        $stmt->execute(['company_id' => $companyId]);
        $stats = ['total' => 0, 'pending' => 0, 'reviewed' => 0, 'accepted' => 0, 'rejected' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $stats[$row['status']] = (int) $row['total'];
            $stats['total'] += (int) $row['total'];
        }
        return $stats;
    }

    public function updateStatusByCompany(int $applicationId, int $companyId, string $status, ?string $companyNote = null): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE applications a
             JOIN jobs j ON j.id = a.job_id
             SET a.status = :status, a.company_note = :note, a.reviewed_at = NOW()
             WHERE a.id = :id AND j.company_id = :company_id'
        );
        $stmt->execute([
            'status' => $status,
            'note' => $companyNote !== null ? trim($companyNote) : null,
            'id' => $applicationId,
            'company_id' => $companyId,
        ]);
        return $stmt->rowCount() > 0;
    }

    public function allForAdmin(string $status = ''): array
    {
        $sql = 'SELECT a.*, j.title AS job_title, cp.company_name, u.name AS student_name, u.email AS student_email
                FROM applications a
                JOIN jobs j ON j.id = a.job_id
                JOIN company_profiles cp ON cp.id = j.company_id
                JOIN users u ON u.id = a.student_id
                WHERE 1=1';
        $params = [];
        if ($status !== '') {
            $sql .= ' AND a.status = :status';
            $params['status'] = $status;
        }
        $sql .= ' ORDER BY a.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM applications')->fetchColumn();
    }

    public function countByStatusGlobal(): array
    {
        $stmt = $this->db->query('SELECT status, COUNT(*) AS total FROM applications GROUP BY status');
        $out = ['pending' => 0, 'reviewed' => 0, 'accepted' => 0, 'rejected' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $out[$row['status']] = (int) $row['total'];
        }
        return $out;
    }
}
