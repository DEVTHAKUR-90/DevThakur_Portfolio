<?php
// Canonical and social preview URLs always point to the public site.
$settings = require __DIR__ . '/../data/settings.php';
$siteUrl = rtrim($settings['siteUrl'], '/');

// Normalize encoded folder names when serving the project in a subdirectory.
$directory = str_replace('\\', '/', dirname(rawurldecode($_SERVER['SCRIPT_NAME'])));
$prefix = rtrim($directory, '/');
$base = implode('/', array_map('rawurlencode', explode('/', $prefix)));

function asset(string $name): string {
    global $base;
    $file = __DIR__ . '/../assets/' . $name;
    return e($base . '/assets/' . $name . '?v=' . substr(hash_file('sha256', $file), 0, 10));
}
