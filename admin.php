<?php
session_start();
include 'db.php';

// 1. حماية مشددة: لا يدخل إلا الأدمن
//if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    //header("Location: login.php");
   // exit();
//}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم المدير العام</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eceff1; margin: 0; }
        .sidebar { width: 220px; background: #263238; color: white; height: 100vh; position: fixed; padding: 20px; }
        .main { margin-right: 230px; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .btn { padding: 10px 15px; border-radius: 4px; text-decoration: none; color: white; margin: 5px; display: inline-block; }
        .btn-add { background: #27ae60; }
        .btn-del { background: #c0392b; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>الإدارة العامة</h2>
    <hr>
    <p>مرحباً يا أدمن</p>
    <a href="logout.php" style="color: #ff5252;">تسجيل خروج</a>
</div>

<div class="main">
    <div class="card">
        <h3>إدارة العيادات</h3>
        <a href="add_clinic.php" class="btn btn-add">+ إضافة عيادة جديدة</a>
        <table>
            <?php
            $clinics = $conn->query("SELECT * FROM clinics");
            while($c = $clinics->fetch_assoc()) {
                echo "<tr><td>{$c['name']}</td><td><a href='delete_clinic.php?id={$c['id']}' class='btn btn-del'>حذف</a></td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="card">
        <h3>إدارة المستخدمين (أطباء وموظفين)</h3>
        <a href="register_user.php" class="btn btn-add">+ إضافة مستخدم جديد</a>
        </div>
</div>

</body>
</html>


  