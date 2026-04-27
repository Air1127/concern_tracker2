<?php
require_once 'db.php';

// Destroy all session data
session_destroy();

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_username'])) {
    setcookie('remember_username', '', time() - 3600, '/');
}

// Redirect to login page
header('Location: login.php');
exit();
?>
