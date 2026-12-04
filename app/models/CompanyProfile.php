<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Security;

class CompanyProfile extends Model
{
    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT cp.*, u.name AS pic_name, u.email AS account_email, u.status AS user_status
             FROM company_profiles cp
             JOIN users u ON u.id = cp.user_id
             WHERE cp.user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT cp.*, u.name AS pic_name, u.email AS account_email, u.status AS user_status
             FROM company_profiles cp
             JOIN users u ON u.id = cp.user_id
             WHERE cp.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createForUser(int $userId, array $data): int
    {
        $baseSlug = Security::slugify((string) ($data['company_name'] ?? 'company'));
        $slug = $baseSlug . '-' . substr(bin2hex(random_bytes(3)), 0, 6);

        $stmt = $this->db->prepare(
            'INSERT INTO company_profiles (user_id, company_name, slug, city, contact_email, contact_phone, verification_status)
             VALUES (:user_id, :company_name, :slug, :city, :contact_email, :contact_phone, :verification_status)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'company_name' => trim((string) $data['company_name']),
            'slug' => $slug,
            'city' => trim((string) ($data['city'] ?? '')),
            'contact_email' => mb_strtolower(trim((string) ($data['contact_email'] ?? ''))),
            'contact_phone' => trim((string) ($data['contact_phone'] ?? '')),
            'verification_status' => 'unverified',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $userId, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE company_profiles
             SET company_name = :company_name,
                 industry = :industry,
                 company_size = :company_size,
                 address = :address,
                 city = :city,
                 description = :description,
                 website = :website,
                 contact_email = :contact_email,
                 contact_phone = :contact_phone
             WHERE user_id = :user_id'
        );
        $stmt->execute([
            'company_name' => trim((string) $data['company_name']),
            'industry' => trim((string) ($data['industry'] ?? '')),
            'company_size' => trim((string) ($data['company_size'] ?? '')),
            'address' => trim((string) ($data['address'] ?? '')),
            'city' => trim((string) ($data['city'] ?? '')),
            'description' => trim((string) ($data['description'] ?? '')),
            'website' => trim((string) ($data['website'] ?? '')),
            'contact_email' => mb_strtolower(trim((string) ($data['contact_email'] ?? ''))),
            'contact_phone' => trim((string) ($data['contact_phone'] ?? '')),
            'user_id' => $userId,
        ]);
    }

    public function updateLogo(int $userId, string $logoPath): void
    {
        $stmt = $this->db->prepare('UPDATE company_profiles SET logo_path = :logo WHERE user_id = :user_id');
        $stmt->execute(['logo' => $logoPath, 'user_id' => $userId]);
    }

    public function submitVerification(int $userId, string $documentNote): void
    {
        $stmt = $this->db->prepare(
            'UPDATE company_profiles
             SET verification_status = "pending",
                 verification_document_note = :note,
                 verification_note = NULL
             WHERE user_id = :user_id'
        );
        $stmt->execute(['note' => trim($documentNote), 'user_id' => $userId]);
    }

    public function updateVerificationStatus(int $companyId, string $status, int $adminUserId, ?string $note = null): void
    {
        $verifiedAt = $status === 'verified' ? date('Y-m-d H:i:s') : null;
        $stmt = $this->db->prepare(
            'UPDATE company_profiles
             SET verification_status = :status,
                 verification_note = :note,
                 verified_by = :admin_id,
                 verified_at = :verified_at
             WHERE id = :id'
        );
        $stmt->execute([
            'status' => $status,
            'note' => $note !== null ? trim($note) : null,
            'admin_id' => $adminUserId,
            'verified_at' => $verifiedAt,
            'id' => $companyId,
        ]);
    }

    public function listAll(?string $verificationStatus = null): array
    {
        $sql = 'SELECT cp.*, u.name AS pic_name, u.email AS account_email, u.status AS user_status,
                       (SELECT COUNT(*) FROM jobs j WHERE j.company_id = cp.id) AS total_jobs
                FROM company_profiles cp
                JOIN users u ON u.id = cp.user_id
                WHERE 1=1';
        $params = [];
        if ($verificationStatus !== null && $verificationStatus !== '') {
            $sql .= ' AND cp.verification_status = :vs';
            $params['vs'] = $verificationStatus;
        }
        $sql .= ' ORDER BY FIELD(cp.verification_status, "pending", "unverified", "rejected", "verified"), cp.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countVerified(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM company_profiles WHERE verification_status = "verified"')->fetchColumn();
    }

    public function countPendingVerification(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM company_profiles WHERE verification_status = "pending"')->fetchColumn();
    }
}
