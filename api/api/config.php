<?php
// Grid to Glory / Sales Quarter Dashboard - PHP + MySQL configuration
// For XAMPP default MySQL, usually: localhost, root, empty password.
// For Hostinger, replace these values with the database details from hPanel.

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'grid_to_glory');
define('DB_USER', 'root');
define('DB_PASS', '');

// Admin password/key used on Admin Login screen.
define('ADMIN_SETUP_KEY', 'admin1234#');
define('ADMIN_MIN_KEY_LENGTH', 8);

// Keep this long and private before final online deployment.
define('TOKEN_SECRET', 'change-this-to-a-long-random-secret-before-hostinger-deployment');

// Upload protection
define('UPLOAD_MAX_MB', 5);
define('APP_ENV', 'php_mysql_xampp_hostinger');
?>
