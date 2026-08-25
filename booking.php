<?php
session_start();
include 'db.php'; // تأكد من وجود ملف الاتصال
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_SESSION['patient_id']; 
    $clinic_id = $_POST['clinic_id'];
    $doctor_id = !empty($_POST['doctor_id']) ? $_POST['doctor_id'] : NULL;
    $res_date = $_POST['res_date'];
    $res_time = $_POST['res_time'];

    $stmt = $conn->prepare("INSERT INTO Reservations (patient_id, doctor_id, clinic_id, reservation_date, reservation_time) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $patient_id, $doctor_id, $clinic_id, $res_date, $res_time);
    
    if ($stmt->execute()) { $message = "تم حجز موعدك بنجاح!"; } 
    else { $message = "حدث خطأ في الحجز."; }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حجز موعد</title>
    <style>
        .container { width: 350px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h2>حجز موعد جديد</h2>
    <p><?php echo $message; ?></p>
    <form action="" method="POST" autocomplete="off">
        <select name="clinic_id" id="clinic" required>
            <option value="">اختر العيادة</option>
            <?php
            $res = $conn->query("SELECT * FROM Clinics");
            while($row = $res->fetch_assoc()) echo "<option value='".$row['clinic_id']."'>".$row['clinic_name']."</option>";
            ?>
        </select>
        
        <select name="doctor_id" id="doctor">
            <option value="">اختر الطبيب (اختياري)</option>
        </select>
        
        <input type="date" name="res_date" required>
        <input type="time" name="res_time" required>
        <button type="submit">تأكيد الحجز</button>
    </form>
</div>

<script>
document.getElementById('clinic').addEventListener('change', function() {
    let cid = this.value;
    fetch('get_doctors.php?clinic_id=' + cid)
        .then(res => res.text())
        .then(data => document.getElementById('doctor').innerHTML = data);
});
</script>
</body>
</html>