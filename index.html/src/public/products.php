<?php
// public/products.php - صفحة المنتجات

try {
    // استخدام فئات النظام
    use App\Models\Product;
    use App\Models\Customer;
    use App\Models\Order;
    
    echo '<div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-boxes me-2"></i>المنتجات المتاحة</h2>
                <p class="text-muted">اختر من بين مجموعة واسعة من المنتجات</p>
            </div>
          </div>';
    
    // إنشاء منتجات تجريبية
    $products = [
        new Product("لابتوب ديل إكس بي إس 13", 4599.99, 15, "LAP-XPS13"),
        new Product("هاتف سامسونج جلاكسي S23", 3499.50, 30, "PHN-S23"),
        new Product("ساعة أبل واتش سيريز 8", 1999.00, 25, "WCH-APPLE8"),
        new Product("سماعات سوني اللاسلكية", 899.99, 50, "HED-SONY"),
        new Product("تابلت سامسونج جلاكسي تاب S8", 2799.00, 20, "TAB-S8"),
    ];
    
    // تطبيق خصومات
    $products[0]->setDiscountPercentage(15);
    $products[1]->setDiscountPercentage(10);
    $products[3]->setDiscountPercentage(20);
    
    // عرض المنتجات
    echo '<div class="row">';
    
    foreach ($products as $product) {
        $originalPrice = $product->getOriginalPrice();
        $finalPrice = $product->getPriceAfterDiscount($originalPrice);
        $discount = $originalPrice - $finalPrice;
        $discountPercent = ($discount / $originalPrice) * 100;
        
        echo '<div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge bg-danger position-absolute" style="top: 10px; right: 10px;">
                            خصم '.round($discountPercent).'%
                        </span>
                        <h5 class="card-title">'.$product->name.'</h5>
                        <p class="text-muted">'.$product->sku.'</p>
                        
                        <div class="mb-3">
                            <span class="text-decoration-line-through text-muted">'.number_format($originalPrice, 2).' ر.س</span>
                            <h4 class="text-primary">'.number_format($finalPrice, 2).' ر.س</h4>
                            <small class="text-success">وفرت '.number_format($discount, 2).' ر.س</small>
                        </div>
                        
                        <div class="mb-3">
                            <span class="badge '.($product->isInStock() ? 'bg-success' : 'bg-danger').'">
                                '.($product->isInStock() ? '🟢 متوفر' : '🔴 غير متوفر').'
                            </span>
                            <span class="ms-2">المخزون: '.$product->quantity.'</span>
                        </div>
                        
                        <button class="btn btn-primary w-100" onclick="addToCart(\''.$product->sku.'\')">
                            <i class="fas fa-cart-plus me-1"></i>أضف للسلة
                        </button>
                    </div>
                </div>
              </div>';
    }
    
    echo '</div>';
    
} catch (Exception $e) {
    echo '<div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>خطأ:</strong> '.$e->getMessage().'
          </div>';
}
?>

<script>
function addToCart(sku) {
    alert('تم إضافة المنتج ' + sku + ' إلى سلة التسوق');
    // هنا يمكن إضافة AJAX لإرسال الطلب للخادم
}
</script>