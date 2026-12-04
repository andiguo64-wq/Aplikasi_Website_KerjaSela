<?php
namespace App\Models;

use App\Core\Model;

class StudentProfile extends Model
{
    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT sp.*, u.name, u.email, u.status AS user_status
             FROM student_profiles sp
             JOIN users u ON u.id = sp.user_id
             WHERE sp.user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createForUser(int $userId, array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO student_profiles (user_id, university, major, semester, skills, preferred_categories, preferred_job_types, available_schedule, location)
             VALUES (:user_id, :university, :major, :semester, :skills, :preferred_categories, :preferred_job_types, :available_schedule, :location)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'university' => trim((string) ($data['university'] ?? '')),
            'major' => trim((string) ($data['major'] ?? '')),
            'semester' => max(1, min(14, (int) ($data['semester'] ?? 1))),
            'skills' => json_encode([], JSON_UNESCAPED_UNICODE),
            'preferred_categories' => json_encode([], JSON_UNESCAPED_UNICODE),
            'preferred_job_types' => json_encode(['part-time', 'internship', 'freelance'], JSON_UNESCAPED_UNICODE),
            'available_schedule' => json_encode([], JSON_UNESCAPED_UNICODE),
            'location' => trim((string) ($data['location'] ?? '')),
        ]);
    }

    public function updateProfile(int $userId, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE student_profiles
             SET university = :university,
                 major = :major,
                 semester = :semester,
                 bio = :bio,
                 skills = :skills,
                 preferred_categories = :preferred_categories,
                 preferred_job_types = :preferred_job_types,
                 available_schedule = :available_schedule,
                 schedule_notes = :schedule_notes,
                 location = :location,
                 phone = :phone
             WHERE user_id = :user_id'
        );
        $stmt->execute([
            'university' => trim((string) ($data['university'] ?? '')),
            'major' => trim((string) ($data['major'] ?? '')),
            'semester' => max(1, min(14, (int) ($data['semester'] ?? 1))),
            'bio' => trim((string) ($data['bio'] ?? '')),
            'skills' => json_encode($data['skills'] ?? [], JSON_UNESCAPED_UNICODE),
            'preferred_categories' => json_encode(array_map('intval', $data['preferred_categories'] ?? []), JSON_UNESCAPED_UNICODE),
            'preferred_job_types' => json_encode($data['preferred_job_types'] ?? [], JSON_UNESCAPED_UNICODE),
            'available_schedule' => json_encode($data['available_schedule'] ?? [], JSON_UNESCAPED_UNICODE),
            'schedule_notes' => trim((string) ($data['schedule_notes'] ?? '')),
            'location' => trim((string) ($data['location'] ?? '')),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'user_id' => $userId,
        ]);
    }

    public function updateCv(int $userId, string $storedPath, string $originalName): void
    {
        $stmt = $this->db->prepare(
            'UPDATE student_profiles
             SET cv_path = :cv_path, cv_original_name = :cv_original_name, cv_uploaded_at = NOW()
             WHERE user_id = :user_id'
        );
        $stmt->execute([
            'cv_path' => $storedPath,
            'cv_original_name' => $originalName,
            'user_id' => $userId,
        ]);
    }

    public function listAll(): array
    {
        $stmt = $this->db->query(
            'SELECT sp.*, u.name, u.email, u.status AS user_status, u.created_at AS registered_at
             FROM student_profiles sp
             JOIN users u ON u.id = sp.user_id
             ORDER BY u.created_at DESC'
        );
        return $stmt->fetchAll();
    }
}
