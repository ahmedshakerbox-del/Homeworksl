<?php

namespace App\Models;

use App\Traits\Discountable;

class Product {
    use Discountable;

    private $id;
    private $name;
    private $price;
    private $quantity;
    private $description;
    private $category;
    private $sku;

    public function __construct(
        string $name, 
        float $price, 
        int $quantity, 
        string $sku,
        string $description = '',
        string $category = 'عام'
    ) {
        $this->setName($name);
        $this->setPrice($price);
        $this->setQuantity($quantity);
        $this->setSku($sku);
        $this->description = $description;
        $this->category = $category;
        $this->id = uniqid('prod_', true);
    }

    // الدوال السحرية
    public function __get($property) {
        if (property_exists($this, $property) && $property !== 'price') {
            return $this->$property;
        }
        
        if ($property === 'price') {
            return $this->getPriceAfterDiscount($this->price);
        }
        
        return null;
    }

    public function __set($property, $value) {
        $setter = 'set' . ucfirst($property);
        if (method_exists($this, $setter)) {
            $this->$setter($value);
        } elseif (property_exists($this, $property)) {
            $this->$property = $value;
        }
    }

    public function __toString(): string {
        return sprintf(
            "المنتج: %s | السعر: %.2f ر.س | المخزون: %d | السعر بعد الخصم: %.2f ر.س",
            $this->name,
            $this->price,
            $this->quantity,
            $this->getPriceAfterDiscount($this->price)
        );
    }

    // Setters مع التحقق من الصحة
    public function setName(string $name): self {
        if (strlen(trim($name)) < 2) {
            throw new \InvalidArgumentException("اسم المنتج يجب أن يكون على الأقل حرفين");
        }
        $this->name = htmlspecialchars(trim($name));
        return $this;
    }

    public function setPrice(float $price): self {
        if ($price < 0) {
            throw new \InvalidArgumentException("السعر لا يمكن أن يكون سالباً");
        }
        $this->price = round($price, 2);
        return $this;
    }

    public function setQuantity(int $quantity): self {
        if ($quantity < 0) {
            throw new \InvalidArgumentException("الكمية لا يمكن أن تكون سالبة");
        }
        $this->quantity = $quantity;
        return $this;
    }

    public function setSku(string $sku): self {
        if (!preg_match('/^[A-Z0-9]{3,10}$/', $sku)) {
            throw new \InvalidArgumentException("SKU يجب أن يحتوي على 3-10 أحرف كبيرة أو أرقام");
        }
        $this->sku = $sku;
        return $this;
    }

    // دوال الأعمال
    public function increaseQuantity(int $amount): self {
        if ($amount < 0) {
            throw new \InvalidArgumentException("القيمة يجب أن تكون موجبة");
        }
        $this->quantity += $amount;
        return $this;
    }

    public function decreaseQuantity(int $amount): self {
        if ($amount < 0) {
            throw new \InvalidArgumentException("القيمة يجب أن تكون موجبة");
        }
        if ($this->quantity < $amount) {
            throw new \RuntimeException("الكمية غير كافية في المخزون");
        }
        $this->quantity -= $amount;
        return $this;
    }

    public function isInStock(): bool {
        return $this->quantity > 0;
    }

    public function getOriginalPrice(): float {
        return $this->price;
    }

    public function getFormattedPrice(): string {
        return number_format($this->getPriceAfterDiscount($this->price), 2) . ' ر.س';
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'original_price' => $this->price,
            'final_price' => $this->getPriceAfterDiscount($this->price),
            'quantity' => $this->quantity,
            'sku' => $this->sku,
            'category' => $this->category,
            'discount_percentage' => $this->getDiscountPercentage(),
            'fixed_discount' => $this->getFixedDiscount(),
            'in_stock' => $this->isInStock()
        ];
    }
}