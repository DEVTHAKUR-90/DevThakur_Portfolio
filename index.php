<?php
declare(strict_types=1);

// The local PHP server ignores .htaccess. Run it with index.php as its router.
$path = rawurldecode(explode('?', $_SERVER['REQUEST_URI'], 2)[0]);
if (PHP_SAPI === 'cli-server') {
    $assetPath = '~^/(?:cv\.pdf|robots\.txt|sitemap\.xml|favicon\.ico|images/[\w-]+\.webp|assets/[\w-]+\.(?:css|js)|assets/fonts/[\w.-]+\.woff2)$~D';
    if (preg_match($assetPath, $path) && is_file(__DIR__ . $path)) {
        return false;
    }
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}

define('PORTFOLIO', true);
ini_set('display_errors', '0');
ini_set('zend.exception_ignore_args', '1');
header_remove('X-Powered-By');
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-cache');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
$scriptNonce = base64_encode(random_bytes(18));
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$scriptNonce'; style-src 'self' 'unsafe-inline'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'; form-action 'self'");
set_exception_handler(static function (Throwable $error): void {
    error_log('Portfolio: ' . $error->getMessage());
    if (!headers_sent()) http_response_code(500);
    echo 'The page could not be loaded. Please try again later.';
});

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

require __DIR__ . '/includes/site.php';
$route = trim(substr($path, strlen($prefix)), '/');
$jobs = $settings['showExperience'] ? require __DIR__ . '/data/experience.php' : [];
$routes = [
    '' => 'home',
    'index.php' => 'home',
    'projects' => 'projects',
    'skills' => 'skills',
    'contact' => 'contact',
    'cv' => 'cv',
];
if ($jobs) {
    $routes['experience'] = 'experience';
}
$page = $routes[$route] ?? 'error';
if ($page === 'error') {
    http_response_code(404);
}

$metadata = require __DIR__ . '/data/metadata.php';
$contact = require __DIR__ . '/data/contact.php';
$meta = $metadata[$page];
$art = require __DIR__ . '/data/controls.php';
$canonical = $siteUrl . '/' . ($page === 'home' ? '' : $page);
require __DIR__ . '/includes/layout.php';
