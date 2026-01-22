<?php

namespace App\Models;

use App\Interfaces\Calculable;
use App\Traits\Timestampable;

class Order implements Calculable {
    use Timestampable;

    private $orderNumber;
    private $customer;
    private $orderDate;
    private $status;
    private $items = [];
    private $shippingAddress;
    private $shippingCost = 0.0;
    private $taxRate = 0.15; // 15% ضريبة
    private $notes = '';

    private const STATUSES = [
        'pending' => 'قيد الانتظار',
        'processing' => 'قيد المعالجة',
        'shipped' => 'تم الشحن',
        'delivered' => 'تم التسليم',
        'cancelled' => 'ملغي'
    ];

    public function __construct(Customer $customer, string $shippingAddress = '') {
        $this->customer = $customer;
        $this->orderNumber = $this->generateOrderNumber();
        $this->orderDate = date('Y-m-d H:i:s');
        $this->status = 'pending';
        $this->shippingAddress = $shippingAddress ?: $customer->address;
        $this->setCreatedAt($this->orderDate);
        $this->setUpdatedAt($this->orderDate);
    }

    // الدوال السحرية
    public function __get($property) {
        if (property_exists($this, $property)) {
            return $this->$property;
        }
        return null;
    }

    public function __set($property, $value) {
        if ($property === 'status' && isset(self::STATUSES[$value])) {
            $this->status = $value;
            $this->setUpdatedAt();
        } elseif (property_exists($this, $property)) {
            $this->$property = $value;
        }
    }

    public function __toString(): string {
        return sprintf(
            "الطلب #%s | العميل: %s | التاريخ: %s | الحالة: %s | الإجمالي: %.2f ر.س",
            $this->orderNumber,
            $this->customer->name,
            $this->orderDate,
            self::STATUSES[$this->status],
            $this->calculateTotal()
        );
    }

    // توليد رقم طلب فريد
    private function generateOrderNumber(): string {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    // إدارة عناصر الطلب
    public function addItem(Product $product, int $quantity = 1): self {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException("الكمية يجب أن تكون أكبر من صفر");
        }

        if (!$product->isInStock()) {
            throw new \RuntimeException("المنتج غير متوفر في المخزون");
        }

        if ($product->quantity < $quantity) {
            throw new \RuntimeException("الكمية المطلوبة غير متوفرة في المخزون");
        }

        $productId = $product->id;
        
        if (isset($this->items[$productId])) {
            $this->items[$productId]['quantity'] += $quantity;
        } else {
            $this->items[$productId] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => $product->getPriceAfterDiscount($product->getOriginalPrice())
            ];
        }

        // تحديث المخزون
        $product->decreaseQuantity($quantity);
        $this->setUpdatedAt();
        
        return $this;
    }

    public function removeItem(string $productId, int $quantity = null): self {
        if (!isset($this->items[$productId])) {
            throw new \RuntimeException("المنتج غير موجود في الطلب");
        }

        if ($quantity === null) {
            // إرجاع الكمية كاملة للمخزون
            $product = $this->items[$productId]['product'];
            $product->increaseQuantity($this->items[$productId]['quantity']);
            unset($this->items[$productId]);
        } else {
            // إرجاع كمية محددة
            if ($quantity <= 0 || $quantity > $this->items[$productId]['quantity']) {
                throw new \InvalidArgumentException("الكمية غير صالحة");
            }
            
            $product = $this->items[$productId]['product'];
            $product->increaseQuantity($quantity);
            
            if ($quantity === $this->items[$productId]['quantity']) {
                unset($this->items[$productId]);
            } else {
                $this->items[$productId]['quantity'] -= $quantity;
            }
        }

        $this->setUpdatedAt();
        return $this;
    }

    // تنفيذ واجهة Calculable
    public function calculateTotal(): float {
        $subtotal = 0.0;
        
        foreach ($this->items as $item) {
            $subtotal += $item['unit_price'] * $item['quantity'];
        }

        $tax = $subtotal * $this->taxRate;
        $total = $subtotal + $tax + $this->shippingCost;
        
        return round($total, 2);
    }

    public function calculateSubtotal(): float {
        $subtotal = 0.0;
        
        foreach ($this->items as $item) {
            $subtotal += $item['unit_price'] * $item['quantity'];
        }
        
        return round($subtotal, 2);
    }

    public function calculateTax(): float {
        return round($this->calculateSubtotal() * $this->taxRate, 2);
    }

    public function getFormattedTotal(): string {
        return number_format($this->calculateTotal(), 2) . ' ر.س';
    }

    // دوال الأعمال
    public function updateStatus(string $status): self {
        if (!isset(self::STATUSES[$status])) {
            throw new \InvalidArgumentException("حالة الطلب غير صالحة");
        }
        
        $this->status = $status;
        $this->setUpdatedAt();
        
        // إذا تم التسليم، تحديث إحصائيات العميل
        if ($status === 'delivered') {
            $this->customer->addOrder($this->calculateTotal());
        }
        
        return $this;
    }

    public function getStatusInArabic(): string {
        return self::STATUSES[$this->status] ?? 'غير معروف';
    }

    public function getItemsCount(): int {
        $count = 0;
        foreach ($this->items as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    public function getItemsSummary(): array {
        $summary = [];
        foreach ($this->items as $item) {
            $summary[] = [
                'product_name' => $item['product']->name,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['unit_price'] * $item['quantity']
            ];
        }
        return $summary;
    }

    public function setShippingCost(float $cost): self {
        if ($cost < 0) {
            throw new \InvalidArgumentException("تكلفة الشحن لا يمكن أن تكون سالبة");
        }
        $this->shippingCost = $cost;
        $this->setUpdatedAt();
        return $this;
    }

    public function setTaxRate(float $rate): self {
        if ($rate < 0 || $rate > 1) {
            throw new \InvalidArgumentException("معدل الضريبة يجب أن يكون بين 0 و 1");
        }
        $this->taxRate = $rate;
        $this->setUpdatedAt();
        return $this;
    }

    public function setNotes(string $notes): self {
        $this->notes = htmlspecialchars(trim($notes));
        $this->setUpdatedAt();
        return $this;
    }

    public function toArray(): array {
        return [
            'order_number' => $this->orderNumber,
            'customer_id' => $this->customer->id,
            'customer_name' => $this->customer->name,
            'order_date' => $this->orderDate,
            'status' => $this->status,
            'status_arabic' => $this->getStatusInArabic(),
            'items_count' => $this->getItemsCount(),
            'items_summary' => $this->getItemsSummary(),
            'subtotal' => $this->calculateSubtotal(),
            'tax' => $this->calculateTax(),
            'shipping_cost' => $this->shippingCost,
            'total' => $this->calculateTotal(),
            'shipping_address' => $this->shippingAddress,
            'notes' => $this->notes,
            'created_at' => $this->getCreatedAt(),
            'updated_at' => $this->getUpdatedAt()
        ];
    }
}