<?php
/* ============================================================
   includes/db.php  —  Database connection
   Used on all PHP pages that need MySQL access
   ============================================================ */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Change to your MySQL username
define('DB_PASS', '');              // Change to your MySQL password
define('DB_NAME', 'pixel_studio');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div class="db-error-box">
         <strong>Database connection failed:</strong><br>' .
         htmlspecialchars(mysqli_connect_error()) .
         '<br><br>Please ensure:<br>
         1. XAMPP / MySQL is running<br>
         2. You have imported pixel_studio.sql<br>
         3. DB credentials in includes/db.php are correct
         </div>');
}

// Set charset to UTF-8 for security
mysqli_set_charset($conn, 'utf8mb4');
?>
