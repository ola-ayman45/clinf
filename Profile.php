<?php
session_start();
include 'db.php';

// 1. التأكد من أن المستخدم مسجل دخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. جلب معلومات المستخدم والحجوزات الخاصة به
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$query = "SELECT a.*, c.name AS clinic_name, u.username AS doctor_name 
          FROM appointments a 
          JOIN clinics c ON a.clinic_id = c.id 
          JOIN users u ON a.doctor_id = u.id 
          WHERE a.user_id = '$user_id'
          ORDER BY a.booking_date DESC"; // ترتيب حسب الأحدث

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ملفي الشخصي</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .profile-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #007bff; color: white; }
    </style>
</head>
<body>

<div class="profile-container">
    <h1>أهلاً بك يا <?php echo htmlspecialchars($username); ?></h1>
    <hr>
    <h3>سجل مواعيدك المحجوزة:</h3>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>العيادة</th>
                <th>الطبيب</th>
                <th>تاريخ الموعد</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['clinic_name']; ?></td>
                <td>د. <?php echo $row['doctor_name']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>لا توجد مواعيد محجوزة حالياً. <a href="booking.php">احجز موعدك الآن!</a></p>
    <?php endif; ?>

    <br>
    <a href="logout.php">تسجيل الخروج</a>
</div>

</body>
</html>
