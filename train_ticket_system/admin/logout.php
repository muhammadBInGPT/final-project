<?php
require_once __DIR__ . "/../config/db.php";
unset($_SESSION['admin_id']); session_destroy();
header("Location: login.php"); exit;
?>
