<?php
declare(strict_types=1);

// Only index.php loads these settings. Keep this file free of secrets.
if (!defined('PORTFOLIO')) {
    http_response_code(403);
    exit;
}
return [
    // Use the public HTTPS origin for canonical and social links.
    'siteUrl' => 'https://devthakur.com',

    'showAvailability' => true,
    'showExperience' => true,
    'projectSearch' => true,
    'projectDetails' => true,
    'featuredFirst' => true,

    // The progress bar still tracks position without easing when motion is off.
    'scrollProgress' => true,
    'animations' => true,
    'pageTransitions' => true,
    'popupMotion' => true,
    'staggerProjects' => true,
    'portraitHover' => true,
    'circularTheme' => true,
];
