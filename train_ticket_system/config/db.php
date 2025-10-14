<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "train_ticket_system";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// เริ่ม session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ตรวจสอบสิทธิ์
function is_admin()
{
    return isset($_SESSION['admin_id']);
}
function is_user()
{
    return isset($_SESSION['user_id']);
}

function require_admin()
{
    if (!is_admin()) {
        header("Location: /train_ticket_system/admin/login.php");
        exit;
    }
}

function require_user()
{
    if (!is_user()) {
        header("Location: /train_ticket_system/user/login.php");
        exit;
    }
}
