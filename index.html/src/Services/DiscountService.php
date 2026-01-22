<?php

namespace App\Services;

use App\Models\Product;

class DiscountService {
    private $seasonalDiscounts = [];
    private $bulkDiscountRules = [];

    public function __construct() {
        $this->initializeDefaultDiscounts();
    }

    private function initializeDefaultDiscounts() {
        // خصومات موسمية
        $this->seasonalDiscounts = [
            'ramadan' => ['percentage' => 15, 'category' => 'all'],
            'eid' => ['percentage' => 10, 'category' => 'all'],
            'black_friday' => ['percentage' => 20, 'category' => 'all']
        ];

        // خصومات الكميات
        $this->bulkDiscountRules = [
            ['min_quantity' => 10, 'percentage' => 5],
            ['min_quantity' => 50, 'percentage' => 10],
            ['min_quantity' => 100, 'percentage' => 15]
        ];
    }

    public function applySeasonalDiscount(Product $product, string $season): Product {
        if (!isset($this->seasonalDiscounts[$season])) {
            return $product;
        }

        $discount = $this->seasonalDiscounts[$season];
        
        // تطبيق الخصم الموسمي
        $currentDiscount = $product->getDiscountPercentage();
        $newDiscount = $currentDiscount + $discount['percentage'];
        
        if ($newDiscount > 100) {
            $newDiscount = 100;
        }
        
        $product->setDiscountPercentage($newDiscount);
        
        return $product;
    }

    public function applyBulkDiscount(Product $product, int $quantity): Product {
        $appliedDiscount = 0;
        
        foreach ($this->bulkDiscountRules as $rule) {
            if ($quantity >= $rule['min_quantity']) {
                $appliedDiscount = max($appliedDiscount, $rule['percentage']);
            }
        }
        
        if ($appliedDiscount > 0) {
            $product->setDiscountPercentage($appliedDiscount);
        }
        
        return $product;
    }

    public function applyCouponDiscount(Product $product, string $couponCode): Product {
        // محاكاة قاعدة بيانات الكوبونات
        $coupons = [
            'SAVE10' => 10,
            'SAVE20' => 20,
            'WELCOME' => 15,
            'SPECIAL25' => 25
        ];
        
        if (isset($coupons[$couponCode])) {
            $product->setDiscountPercentage($coupons[$couponCode]);
        }
        
        return $product;
    }

    public function calculateBestDiscount(Product $product, int $quantity = 1, array $context = []): array {
        $originalPrice = $product->getOriginalPrice();
        $discounts = [];
        
        // الخصم الحالي للمنتج
        $currentDiscount = $product->getDiscountPercentage();
        $currentPrice = $product->getPriceAfterDiscount($originalPrice);
        $discounts['current'] = [
            'type' => 'product_discount',
            'percentage' => $currentDiscount,
            'final_price' => $currentPrice,
            'saving' => $originalPrice - $currentPrice
        ];
        
        // خصم الكمية
        $bulkProduct = clone $product;
        $this->applyBulkDiscount($bulkProduct, $quantity);
        $bulkPrice = $bulkProduct->getPriceAfterDiscount($originalPrice);
        $discounts['bulk'] = [
            'type' => 'bulk_discount',
            'percentage' => $bulkProduct->getDiscountPercentage(),
            'final_price' => $bulkPrice,
            'saving' => $originalPrice - $bulkPrice
        ];
        
        // خصم موسمي (إذا وجد)
        if (isset($context['season'])) {
            $seasonalProduct = clone $product;
            $this->applySeasonalDiscount($seasonalProduct, $context['season']);
            $seasonalPrice = $seasonalProduct->getPriceAfterDiscount($originalPrice);
            $discounts['seasonal'] = [
                'type' => 'seasonal_discount',
                'percentage' => $seasonalProduct->getDiscountPercentage(),
                'final_price' => $seasonalPrice,
                'saving' => $originalPrice - $seasonalPrice
            ];
        }
        
        // العثور على أفضل خصم
        $bestDiscount = $discounts['current'];
        foreach ($discounts as $discount) {
            if ($discount['saving'] > $bestDiscount['saving']) {
                $bestDiscount = $discount;
            }
        }
        
        return [
            'best_discount' => $bestDiscount,
            'all_discounts' => $discounts,
            'original_price' => $originalPrice
        ];
    }

    public function addSeasonalDiscount(string $season, int $percentage, string $category = 'all'): self {
        if ($percentage < 0 || $percentage > 100) {
            throw new \InvalidArgumentException("نسبة الخصم يجب أن تكون بين 0 و 100");
        }
        
        $this->seasonalDiscounts[$season] = [
            'percentage' => $percentage,
            'category' => $category
        ];
        
        return $this;
    }

    public function addBulkDiscountRule(int $minQuantity, int $percentage): self {
        if ($minQuantity <= 0) {
            throw new \InvalidArgumentException("الحد الأدنى للكمية يجب أن يكون أكبر من صفر");
        }
        
        $this->bulkDiscountRules[] = [
            'min_quantity' => $minQuantity,
            'percentage' => $percentage
        ];
        
        // ترتيب القواعد تنازلياً حسب الكمية
        usort($this->bulkDiscountRules, function($a, $b) {
            return $b['min_quantity'] <=> $a['min_quantity'];
        });
        
        return $this;
    }
}