<?php
/**
 * Adytasia.net local application configuration.
 */

define('SITE_NAME', 'ADYTASIA');
define('SITE_URL', 'http://localhost:8080');
define('WHATSAPP_NUMBER', '918302405949');
define('GA_MEASUREMENT_ID', 'G-CVCHS7Y6ZL');
define('GETSITECONTROL_ID', 'g4dqn08w');
define('BACKEND_AUTH_AVAILABLE', true);

// Optional localhost Google reCAPTCHA credentials via environment variables
define('RECAPTCHA_SITE_KEY', getenv('RECAPTCHA_SITE_KEY') ?: '');
define('RECAPTCHA_SECRET_KEY', getenv('RECAPTCHA_SECRET_KEY') ?: '');
