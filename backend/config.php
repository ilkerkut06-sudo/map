<?php
// EvoSmartMap PRO - Configuration File
// Author: Jules

// Prevent direct script access
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403);
    die("Forbidden");
}

// -- Environment Settings --
// Set to 'development' for verbose error reporting, 'production' for none.
define('ENVIRONMENT', 'development');

// -- Error Reporting --
if (ENVIRONMENT == 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// -- Application Settings --
define('APP_NAME', 'EvoSmartMap PRO');
define('BASE_URL', 'http://localhost/evosmartmap'); // Change this to your actual base URL

// -- Database Configuration --
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'evosmartmap_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Use a strong password in production
define('DB_CHARSET', 'utf8mb4');

// -- Security & JWT Configuration --
// IMPORTANT: Generate a strong, unique, and secret key for JWT signing.
// You can use an online generator or a command like: openssl rand -base64 32
define('JWT_SECRET_KEY', 'YOUR_SUPER_SECRET_AND_STRONG_JWT_KEY_HERE');
define('JWT_ISSUER', 'EvoSmartMapPRO');
define('JWT_AUDIENCE', 'EvoSmartMapPRO_Users');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION_SECONDS', 3600); // 1 hour token validity

// -- API Rate Limiting (Optional - Example) --
define('RATE_LIMIT_ENABLED', true);
define('RATE_LIMIT_REQUESTS', 100); // Max requests
define('RATE_LIMIT_TIMEFRAME', 60); // In seconds

// -- Timezone --
date_default_timezone_set('UTC');

// -- Headers --
// Set common security headers. Adjust as needed.
header("Content-Security-Policy: default-src 'self'; script-src 'self'; object-src 'none';");
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), microphone=()");

// -- TKGM WFS Service URL --
define('TKGM_WFS_URL', 'https://cbs.tkgm.gov.tr/megsisweb/wfs');
