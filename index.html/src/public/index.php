<?php
// public/index.php - نسخة متوافقة مع XAMPP

// إعدادات المسارات
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/src');
define('PUBLIC_PATH', __DIR__);

// تحميل Composer autoload
require_once BASE_PATH . '/vendor/autoload.php';

// إعدادات الوقت
date_default_timezone_set('Asia/Riyadh');

// بدء الجلسة
session_start();

// التحقق من التثبيت
if (!file_exists(BASE_PATH . '/vendor/autoload.php')) {
    die("<h1>⚠️ يرجى تثبيت Composer أولاً</h1>
         <p>افتح Terminal في مجلد المشروع واكتب:</p>
         <pre>composer install</pre>
         <p>ثم أعد تحميل الصفحة</p>");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر إلكتروني - XAMPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
        }
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            padding: 3rem 1rem;
            color: white;
            border-radius: 0 0 30px 30px;
            margin-bottom: 2rem;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.
                    .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
        }
        .nav-link {
            color: #555;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .nav-link:hover {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary);
        }
        .feature-box {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 15px;
            margin: 15px 0;
        }
        .feature-box i {
            font-size: 3rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        .xampp-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
    </style>
</head>
<body>

<!-- شريط التنقل -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            <i class="fas fa-store me-2"></i>متجرنا الإلكتروني
        </a>
        <div class="d-flex">
            <a href="?page=products" class="btn btn-primary me-2">
                <i class="fas fa-shopping-cart me-1"></i> ابدأ التسوق
            </a>
            <a href="?page=admin" class="btn btn-outline-primary">
                <i class="fas fa-cog me-1"></i> لوحة التحكم
            </a>
        </div>
    </div>
</nav>

<!-- المحتوى الرئيسي -->
<div class="container py-4">
    
    <?php
    // صفحة افتراضية للبدء
    $page = $_GET['page'] ?? 'home';
    
    switch($page) {
        case 'home':
            include 'home.php';
            break;
        case 'products':
            include 'products.php';
            break;
        case 'admin':
            include 'admin.php';
            break;
        default:
            include 'home.php';
    }
    ?>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // رسالة ترحيبية
    console.log('🚀 متجر إلكتروني يعمل على XAMPP');
</script>
</body>
</html>