<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/core/autoload.php';
require_once dirname(__DIR__) . '/app/core/helpers.php';

use App\Core\Router;
use App\Core\Security;

date_default_timezone_set((string) ks_config('app', 'timezone', 'Asia/Jakarta'));

$isDebug = (bool) ks_config('app', 'debug', false) && ks_config('app', 'env', 'local') !== 'production';
ini_set('display_errors', $isDebug ? '1' : '0');
error_reporting($isDebug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_NOTICE);

Security::startSession();

set_exception_handler(static function (\Throwable $e) use ($isDebug): void {
    ks_log_error($e->getMessage(), [
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);

    http_response_code(500);
    $errorCode = 500;
    $errorMessage = $isDebug
        ? $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'
        : 'Terjadi gangguan pada sistem. Silakan coba beberapa saat lagi.';

    $errorView = ks_base_path('app/views/errors/error.php');
    if (is_file($errorView)) {
        $pageTitle = 'Terjadi Kesalahan';
        require $errorView;
        exit;
    }
    echo e($errorMessage);
    exit;
});

$router = new Router();
require ks_base_path('routes/web.php');

$router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $_SERVER['REQUEST_URI'] ?? '/'
);
