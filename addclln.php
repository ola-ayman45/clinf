<?php
// تضمين ملف الاتصال بقاعدة البيانات
include 'db.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // جلب البيانات من النموذج مع التأكد من اسم الحقل
    $clinic_name = $_POST['clinic_name'];
    $location = $_POST['location']; // أضفنا هذا لأن جدولك يحتوي على عمود location
    
    // استعلام الإدخال - تأكد أن الأسماء تطابق ما في قاعدة البيانات
    $sql = "INSERT INTO clinics (clinic_name, location) VALUES ('$clinic_name', '$location')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "<div style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 10px;'>تم إضافة العيادة بنجاح!</div>";
    } else {
        $message = "<div style='background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 10px;'>خطأ في قاعدة البيانات: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة عيادة جديدة</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #219150; }
    </style>
</head>
<body>

<div class="card">
    <h2>إضافة قسم/عيادة</h2>
    <?php echo $message; ?>
    <form method="POST">
        <label>اسم العيادة:</label>
        <input type="text" name="clinic_name" placeholder="مثلاً: عيادة الأسنان" required>
        
        <label>الموقع (location):</label>
        <input type="text" name="location" placeholder="مثلاً: الطابق الأول" required>
        
        <button type="submit">حفظ العيادة</button>
    </form>
</div>

</body>
</html>