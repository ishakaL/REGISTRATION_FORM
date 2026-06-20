<?php
session_start();

// Destroy session and redirect to login
if (isset($_SESSION['admin_id'])) {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
}

session_destroy();

header('Location: login.php');
exit;
?>
