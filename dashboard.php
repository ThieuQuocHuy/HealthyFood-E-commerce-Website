<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
echo "<script>alert('Chào mừng bạn đến với HealthyFood!'); window.location.href='index.php';</script>";
?>