<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'suzuki_parts_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// App Constants
define('APP_NAME', 'Suzuki Parts Store');
define('BASE_URL', 'http://localhost/projet-web-dev/');

// Session start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
