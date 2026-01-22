<?php
// ecommerce-system/index.php - ملف إعادة التوجيه

// الإعدادات
define('BASE_URL', 'http://localhost/ecommerce-system/public/');

// التحقق من وجود مجلد public
if (!is_dir(__DIR__ . '/public')) {
    die("<h1>خطأ: مجلد public غير موجود!</h1>");
}

// إعادة التوجيه إلى public/index.php
header('Location: ' . BASE_URL);
exit();
?>