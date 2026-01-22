<?php
// public/admin.php - لوحة التحكم الإدارية

// محاكاة تسجيل دخول المدير
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo '<div class="text-center mt-5">
            <div class="card p-5 mx-auto" style="max-width: 500px;">
                <h3><i class="fas fa-lock me-2"></i>لوحة التحكم</h3>
                <p class="text-muted mb-4">يجب تسجيل الدخول للوصول للوحة التحكم</p>
                
                <form method="post" action="?page=admin&action=login" class="mb-3">
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="اسم المستخدم" name="username" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" placeholder="كلمة المرور" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt me-1"></i>تسجيل الدخول
                    </button>
                </form>
                
                <p class="text-muted small">
                    <strong>بيانات تجريبية:</strong><br>
                    المستخدم: admin<br>
                    كلمة المرور: 123456
                </p>
            </div>
          </div>';
    exit();
}

// بعد تسجيل الدخول
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم الإدارية</h2>
            <a href="?page=admin&action=logout" class="btn btn-outline-danger">
                <i class="fas fa-sign-out-alt me-1"></i>تسجيل الخروج
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h1>5</h1>
                <p>منتجات</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h1>12</h1>
                <p>عملاء</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <h1>8</h1>
                <p>طلبات</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h1>4,299</h1>
                <p>إيرادات (ر.س)</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-cube me-2"></i>إدارة المنتجات</h5>
            </div>
            <div class="card-body">
                <a href="#" class="btn btn-outline-primary btn-sm mb-2">
                    <i class="fas fa-plus me-1"></i>إضافة منتج جديد
                </a>
                <table class="table table-sm">
                    <tr>
                        <th>المنتج</th>
                        <th>المخزون</th>
                        <th>الحالة</th>
                    </tr>
                    <tr>
                        <td>لابتوب ديل</td>
                        <td>15</td>
                        <td><span class="badge bg-success">متوفر</span></td>
                    </tr>
                    <tr>
                        <td>هاتف سامسونج</td>
                        <td>3</td>
                        <td><span class="badge bg-warning">منخفض</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>آخر الطلبات</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>الحالة</th>
                    </tr>
                    <tr>
                        <td>#ORD-001</td>
                        <td>أحمد محمد</td>
                        <td><span class="badge bg-info">قيد المعالجة</span></td>
                    </tr>
                    <tr>
                        <td>#ORD-002</td>
                        <td>سارة خالد</td>
                        <td><span class="badge bg-success">مكتمل</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>