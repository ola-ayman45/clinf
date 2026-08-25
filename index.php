<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام العيادة الذكي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero { background: linear-gradient(135deg, #0d6efd, #0099ff); color: white; padding: 100px 0; }
        .card-custom { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🏥 عيادتي الرقمية</a>
    </div>
</nav>

<header class="hero text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">أهلاً بك في نظام العيادة الذكي</h1>
        
        <p class="lead">نظام متكامل لإدارة المرضى، المواعيد، والتقارير الطبية بكل سهولة واحترافية.</p>
    </div>
    
</header>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-4 text-center">
                <h4 class="mb-4">ابدأ الآن</h4>
                <div class="d-grid gap-3">
                    <a href="longin.php" class="btn btn-primary btn-lg">تسجيل الدخول (Log In)</a>
                    <a href="singup.php" class="btn btn-outline-primary btn-lg">إنشاء حساب جديد (Sign Up)</a>
                </div>
                
                
                <hr class="my-4">
                <p class="text-muted">نظام مغلق - تأكد من اتصالك بقاعدة البيانات</p>
                
            </div>
        </div>
    </div>
    
</section>

</body>
</html>
