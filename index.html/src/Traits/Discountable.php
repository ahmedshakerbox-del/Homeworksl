<?php

namespace App\Traits;

trait Discountable {
    protected $discountPercentage = 0;
    protected $fixedDiscount = 0;

    public function setDiscountPercentage(float $percentage): self {
        if ($percentage < 0 || $percentage > 100) {
            throw new \InvalidArgumentException("نسبة الخصم يجب أن تكون بين 0 و 100");
        }
        $this->discountPercentage = $percentage;
        return $this;
    }

    public function setFixedDiscount(float $amount): self {
        if ($amount < 0) {
            throw new \InvalidArgumentException("قيمة الخصم الثابت يجب أن تكون موجبة");
        }
        $this->fixedDiscount = $amount;
        return $this;
    }

    public function calculateDiscountAmount(float $originalPrice): float {
        $percentageDiscount = $originalPrice * ($this->discountPercentage / 100);
        return min($percentageDiscount + $this->fixedDiscount, $originalPrice);
    }

    public function getPriceAfterDiscount(float $originalPrice): float {
        $discount = $this->calculateDiscountAmount($originalPrice);
        return max(0, $originalPrice - $discount);
    }

    public function getDiscountPercentage(): float {
        return $this->discountPercentage;
    }

    public function getFixedDiscount(): float {
        return $this->fixedDiscount;
    }
}