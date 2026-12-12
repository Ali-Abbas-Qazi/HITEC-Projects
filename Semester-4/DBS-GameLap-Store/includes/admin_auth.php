<?php
// Simple admin authentication check.
// Include this at the top of every admin page (after config.php).
session_start();

// Hardcoded admin credentials (appropriate for a university project)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>
