<?php
session_start();
include 'db.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // استعلام لجلب البيانات - تأكد أن اسم الجدول Users (حرف U كبير)
    $stmt = $conn->prepare("SELECT user_id, password FROM Users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // التحقق من كلمة المرور المشفرة
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            header("Location: booking.php");
            exit();
        } else {
            $message = "كلمة المرور غير صحيحة.";
        }
    } else {
        $message = "اسم المستخدم غير موجود.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
    
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; background-color: #f9f9f9; }
        .box { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

<div class="box">
    <h2>تسجيل الدخول</h2>
    <?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
    
    <form method="POST" action="longin.php" autocomplete="off">
        <input type="text" name="username" placeholder="اسم المستخدم" required autocomplete="off">
        <input type="password" name="password" placeholder="كلمة المرور" required autocomplete="off">
        <button type="submit">دخول</button>
    </form>
</div>

</body>
</html>