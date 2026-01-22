<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kids_learning');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Time zone
date_default_timezone_set('UTC');

// Other configurations
define('SITE_URL', 'http://localhost/kids_learning');
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/kids_learning/uploads');

// File upload configuration
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('ALLOWED_AUDIO_TYPES', ['mp3', 'wav']);
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Session configuration - must be before session_start()
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 1);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => true,
        'httponly' => true
    ]);
    session_start();
}

// Create required directories if they don't exist
$directories = [
    __DIR__ . '/../assets/images/categories',
    __DIR__ . '/../assets/images/vocabulary',
    __DIR__ . '/../assets/audio',
    __DIR__ . '/../logs'
];

foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}
?> 