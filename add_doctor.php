<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استقبال البيانات
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone_number'];
    $age = $_POST['age'];
    $clinic_id = $_POST['clinic_id'];
    $role_id = 1; // 1 للأطباء

    $conn->begin_transaction();
    try {
        // 1. إضافة بيانات الدخول
        $stmt1 = $conn->prepare("INSERT INTO Users (username, password, role_id) VALUES (?, ?, ?)");
        $stmt1->bind_param("ssi", $username, $password, $role_id);
        $stmt1->execute();
        $user_id = $conn->insert_id;

        // 2. إضافة بيانات الطبيب
        $stmt2 = $conn->prepare("INSERT INTO Doctors (user_id, full_name, phone_number, age, clinic_id) VALUES (?, ?, ?, ?, ?)");
        $stmt2->bind_param("issii", $user_id, $full_name, $phone, $age, $clinic_id);
        $stmt2->execute();

        $conn->commit();
        $message = "تم إضافة الطبيب بنجاح!";
    } catch (Exception $e) {
        $conn->rollback();
        $message = "حدث خطأ: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة طبيب</title>
    <style>
        /* نفس التنسيق الجميل الذي اعتمدناه */
        body { font-family: sans-serif; display: flex; flex-direction: column; align-items: center; background-color: #f4f4f9; padding-top: 30px; }
        .form-container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 350px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>إضافة طبيب جديد</h2>
    <p style="color: green;"><?php echo $message; ?></p>
    
    <form action="" method="POST" autocomplete="off">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <input type="text" name="full_name" placeholder="اسم الطبيب" required>
        <input type="text" name="phone_number" placeholder="رقم الجوال" required>
        <input type="number" name="age" placeholder="العمر" required>
        
        <select name="clinic_id" required>
            <option value="">اختر العيادة...</option>
            <?php
            $clinics = $conn->query("SELECT * FROM Clinics");
            while($row = $clinics->fetch_assoc()) {
                echo "<option value='".$row['clinic_id']."'>".$row['clinic_name']."</option>";
            }
            ?>
        </select>
        <button type="submit">إضافة الطبيب</button>
    </form>
</div>

</body>
</html>