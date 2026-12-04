<?php
namespace App\Core;

class Uploader
{
    public static function uploadCv(array $file): array
    {
        $maxBytes = (int) ks_config('branding', 'site.max_cv_size_bytes', 2097152);
        $error = self::validateUpload($file, ['application/pdf'], ['pdf'], $maxBytes, 'CV');
        if ($error !== null) {
            return ['ok' => false, 'error' => $error];
        }

        // Verify PDF magic header (%PDF-)
        $fh = @fopen($file['tmp_name'], 'rb');
        $header = $fh ? fread($fh, 5) : '';
        if ($fh) {
            fclose($fh);
        }
        if ($header !== '%PDF-') {
            return ['ok' => false, 'error' => 'File CV bukan dokumen PDF yang valid.'];
        }

        $targetDir = ks_base_path('public/uploads/cvs');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $storedName = bin2hex(random_bytes(16)) . '.pdf';
        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['ok' => false, 'error' => 'Gagal menyimpan file CV ke server.'];
        }

        return [
            'ok' => true,
            'path' => $storedName,
            'original_name' => self::sanitizeOriginalName((string) ($file['name'] ?? 'cv.pdf')),
        ];
    }

    public static function uploadLogo(array $file): array
    {
        $maxBytes = (int) ks_config('branding', 'site.max_logo_size_bytes', 2097152);
        $allowedMimes = ['image/png', 'image/jpeg', 'image/webp'];
        $allowedExts = ['png', 'jpg', 'jpeg', 'webp'];
        $error = self::validateUpload($file, $allowedMimes, $allowedExts, $maxBytes, 'Logo');
        if ($error !== null) {
            return ['ok' => false, 'error' => $error];
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            return ['ok' => false, 'error' => 'File logo bukan gambar yang valid.'];
        }

        $ext = match ($info['mime'] ?? '') {
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            default => null,
        };
        if ($ext === null) {
            return ['ok' => false, 'error' => 'Format gambar logo harus PNG, JPG, atau WEBP.'];
        }

        $targetDir = ks_base_path('public/uploads/logos');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $storedName = bin2hex(random_bytes(16)) . '.' . $ext;
        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['ok' => false, 'error' => 'Gagal menyimpan logo perusahaan.'];
        }

        return [
            'ok' => true,
            'path' => $storedName,
        ];
    }

    private static function validateUpload(array $file, array $allowedMimes, array $allowedExts, int $maxBytes, string $label): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $label . ' belum dipilih.';
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return 'Terjadi kesalahan saat mengunggah ' . $label . '.';
        }
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return 'Sumber file ' . $label . ' tidak valid.';
        }
        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
            $maxMb = round($maxBytes / 1048576, 1);
            return "Ukuran {$label} maksimal {$maxMb} MB.";
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            return "Ekstensi file {$label} tidak diizinkan.";
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!in_array($mime, $allowedMimes, true)) {
            return "Tipe konten file {$label} tidak valid.";
        }

        return null;
    }

    private static function sanitizeOriginalName(string $name): string
    {
        $base = basename(str_replace('\\', '/', $name));
        $clean = preg_replace('/[^a-zA-Z0-9._-]/', '_', $base) ?? 'cv.pdf';
        return mb_substr($clean, 0, 120);
    }
}
