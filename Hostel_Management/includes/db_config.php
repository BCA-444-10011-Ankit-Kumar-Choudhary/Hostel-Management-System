<?php
require_once 'config.php';
// Secure session handling
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hide all errors from the UI for a professional look
error_reporting(0);

// Redirect logic to protect admin pages - Only if in /admin/ directory
if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false && !isset($_SESSION['admin_logged_in']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}

// Database Credentials
$host = "localhost";
$user = "root";
$pass = "";
$db = "hostel_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("The system is currently undergoing maintenance. Please try again later.");
}
?>