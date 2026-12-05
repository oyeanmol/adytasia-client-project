<?php
/**
 * Adytasia.net application configuration.
 */

$scheme = 'http';
if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
    $candScheme = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
    if (in_array($candScheme, ['http', 'https'], true)) {
        $scheme = $candScheme;
    }
} elseif (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    $scheme = 'https';
}
$rawHost = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost:8080');
$host = preg_match('/^[a-zA-Z0-9.\-:]+$/', $rawHost) ? $rawHost : 'localhost:8080';
$detectedUrl = $scheme . '://' . $host;

define('SITE_NAME', 'FameGrowHub');
define('SITE_URL', rtrim((string) (getenv('APP_URL') ?: $detectedUrl), '/'));
define('WHATSAPP_NUMBER', '918302405949');
define('GA_MEASUREMENT_ID', 'G-CVCHS7Y6ZL');
define('GETSITECONTROL_ID', 'g4dqn08w');
define('BACKEND_AUTH_AVAILABLE', true);

// Optional Google reCAPTCHA credentials via environment variables
define('RECAPTCHA_SITE_KEY', getenv('RECAPTCHA_SITE_KEY') ?: '');
define('RECAPTCHA_SECRET_KEY', getenv('RECAPTCHA_SECRET_KEY') ?: '');
