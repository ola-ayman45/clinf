<?php
session_start();
// إذا لم يكن هناك "جلسة" مفتوحة، أعده لصفحة الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>