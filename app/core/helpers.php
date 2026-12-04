<?php
/**
 * Global helper functions for KerjaSela MVC
 */

if (!function_exists('ks_base_path')) {
    function ks_base_path(string $path = ''): string
    {
        $root = dirname(__DIR__, 2);
        return $path !== '' ? $root . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR) : $root;
    }
}

if (!function_exists('ks_config')) {
    function ks_config(string $file, ?string $key = null, mixed $default = null): mixed
    {
        static $cache = [];
        if (!isset($cache[$file])) {
            $path = ks_base_path('config/' . $file . '.php');
            $cache[$file] = is_file($path) ? require $path : [];
        }
        if ($key === null) {
            return $cache[$file];
        }
        $segments = explode('.', $key);
        $value = $cache[$file];
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}

if (!function_exists('ks_base_url')) {
    function ks_base_url(): string
    {
        static $detected = null;
        if ($detected !== null) {
            return $detected;
        }

        $configured = (string) ks_config('app', 'url', '');
        if ($configured !== '') {
            $detected = rtrim($configured, '/');
            return $detected;
        }

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $scriptDir = rtrim(dirname($scriptName), '/');
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        if ($scriptDir !== '' && $scriptDir !== '.' && str_ends_with($scriptDir, '/public')) {
            $parentDir = substr($scriptDir, 0, -strlen('/public'));
            if (str_starts_with($requestPath, $scriptDir)) {
                $detected = $scriptDir;
                return $detected;
            }
            if ($parentDir !== '' && str_starts_with($requestPath, $parentDir)) {
                $detected = $parentDir;
                return $detected;
            }
        }

        $detected = ($scriptDir === '.' || $scriptDir === '/') ? '' : $scriptDir;
        return $detected;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = ks_base_url();
        $cleanPath = '/' . ltrim($path, '/');
        if ($cleanPath === '/') {
            return $base !== '' ? $base . '/' : '/';
        }
        return $base . $cleanPath;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return \App\Core\Security::csrfToken();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $value = null): mixed
    {
        if (func_num_args() === 2) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $val = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $val;
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return $_SESSION['_old'][$key] ?? $default;
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('is_role')) {
    function is_role(string $role): bool
    {
        $user = auth_user();
        return $user !== null && ($user['role'] ?? '') === $role;
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah(?int $min, ?int $max = null, string $period = 'month', bool $negotiable = false): string
    {
        if ($negotiable && empty($min) && empty($max)) {
            return 'Negosiasi';
        }
        $periodMap = [
            'hour' => '/jam',
            'day' => '/hari',
            'week' => '/minggu',
            'month' => '/bulan',
            'project' => '/proyek',
        ];
        $suffix = $periodMap[$period] ?? '';
        $fmt = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');

        if ($min && $max && $max > $min) {
            return $fmt($min) . ' - ' . $fmt($max) . $suffix;
        }
        if ($min) {
            return $fmt($min) . $suffix;
        }
        if ($max) {
            return 'Hingga ' . $fmt($max) . $suffix;
        }
        return 'Kompetitif';
    }
}

if (!function_exists('job_type_label')) {
    function job_type_label(string $type): string
    {
        return match ($type) {
            'part-time' => 'Part-Time',
            'internship' => 'Magang',
            'freelance' => 'Freelance',
            default => ucfirst($type),
        };
    }
}

if (!function_exists('work_mode_label')) {
    function work_mode_label(string $mode): string
    {
        return match ($mode) {
            'onsite' => 'Onsite',
            'remote' => 'Remote',
            'hybrid' => 'Hybrid',
            default => ucfirst($mode),
        };
    }
}

if (!function_exists('status_badge_class')) {
    function status_badge_class(string $status): string
    {
        return match ($status) {
            'accepted', 'verified', 'active' => 'ks-badge-success',
            'reviewed', 'pending' => 'ks-badge-warning',
            'rejected', 'suspended', 'closed' => 'ks-badge-danger',
            default => 'ks-badge-neutral',
        };
    }
}

if (!function_exists('status_label_id')) {
    function status_label_id(string $status): string
    {
        return match ($status) {
            'pending' => 'Pending',
            'reviewed' => 'Reviewed',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
            'active' => 'Aktif',
            'closed' => 'Ditutup',
            'draft' => 'Draft',
            'suspended' => 'Dinonaktifkan',
            'inactive' => 'Nonaktif',
            'unverified' => 'Belum Diajukan',
            'verified' => 'Terverifikasi',
            default => ucfirst($status),
        };
    }
}

if (!function_exists('ks_initials')) {
    function ks_initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';
        foreach ($words as $w) {
            if ($w !== '') {
                $letters .= mb_strtoupper(mb_substr($w, 0, 1));
            }
            if (mb_strlen($letters) >= 2) {
                break;
            }
        }
        return $letters !== '' ? $letters : 'KS';
    }
}

if (!function_exists('ks_log_error')) {
    function ks_log_error(string $message, array $context = []): void
    {
        $logDir = ks_base_path('storage/logs');
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . DIRECTORY_SEPARATOR . 'app-' . date('Y-m-d') . '.log';
        $entry = sprintf(
            "[%s] %s %s\n",
            date('Y-m-d H:i:s'),
            $message,
            $context !== [] ? json_encode($context, JSON_UNESCAPED_UNICODE) : ''
        );
        @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}
