<?php
session_start();
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $id_number = $_POST['id_number'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // معالجة رفع الملف (التقرير الطبي)
    $report_path = NULL;
    if (isset($_FILES['medical_report']) && $_FILES['medical_report']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir);
        $report_path = $upload_dir . time() . '_' . basename($_FILES['medical_report']['name']);
        move_uploaded_file($_FILES['medical_report']['tmp_name'], $report_path);
    }

    $stmt1 = $conn->prepare("INSERT INTO Users (username, password) VALUES (?, ?)");
    $stmt1->bind_param("ss", $username, $password);
    if ($stmt1->execute()) {
        $user_id = $stmt1->insert_id;

        $stmt2 = $conn->prepare("INSERT INTO Patients (user_id, full_name, id_number, phone, age, medical_report) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt2->bind_param("isssis", $user_id, $full_name, $id_number, $phone, $age, $report_path);
        
        if ($stmt2->execute()) {
            $_SESSION['user_id'] = $user_id;
            header("Location: booking.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل مريض</title>
    <style>
        .box { width: 400px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
        input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h2>بيانات المريض والتقرير الطبي</h2>
    <form method="POST" enctype="multipart/form-data" autocomplete="off">
        <input type="text" name="full_name" placeholder="الاسم الكامل" required>
        <input type="text" name="id_number" placeholder="رقم الهوية" required>
        <input type="text" name="phone" placeholder="رقم الجوال" required>
        <input type="number" name="age" placeholder="العمر" required>
        
        <label>إرفاق التقرير الطبي (إن وجد):</label>
        <input type="file" name="medical_report" accept="image/*,.pdf">
        
        <hr>
        <input type="text" name="username" placeholder="اسم المستخدم" required autocomplete="off">
        <input type="password" name="password" placeholder="كلمة المرور" required autocomplete="off">
        <button type="submit">تسجيل وبدء الحجز</button>
    </form>
</div>
</body>
</html>