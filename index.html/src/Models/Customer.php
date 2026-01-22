<?php

namespace App\Models;

use App\Traits\Timestampable;

class Customer {
    use Timestampable;

    private $id;
    private $name;
    private $email;
    private $registrationDate;
    private $phone;
    private $address;
    private $isActive;
    private $totalOrders = 0;
    private $totalSpent = 0.0;

    public function __construct(
        string $name, 
        string $email, 
        string $phone = '',
        string $address = ''
    ) {
        $this->setName($name);
        $this->setEmail($email);
        $this->setPhone($phone);
        $this->address = $address;
        $this->id = uniqid('cust_', true);
        $this->registrationDate = date('Y-m-d');
        $this->isActive = true;
        $this->setCreatedAt();
        $this->setUpdatedAt();
    }

    // الدوال السحرية
    public function __get($property) {
        if (property_exists($this, $property)) {
            return $this->$property;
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
            "العميل: %s | البريد: %s | تاريخ التسجيل: %s | العضوية: %s يوم",
            $this->name,
            $this->email,
            $this->registrationDate,
            $this->calculateMembershipAge()
        );
    }

    // Setters مع التحقق من الصحة
    public function setName(string $name): self {
        if (strlen(trim($name)) < 2) {
            throw new \InvalidArgumentException("اسم العميل يجب أن يكون على الأقل حرفين");
        }
        $this->name = htmlspecialchars(trim($name));
        return $this;
    }

    public function setEmail(string $email): self {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("البريد الإلكتروني غير صالح");
        }
        $this->email = strtolower(trim($email));
        return $this;
    }

    public function setPhone(string $phone): self {
        if ($phone && !preg_match('/^[\d\s\-\+\(\)]{10,15}$/', $phone)) {
            throw new \InvalidArgumentException("رقم الهاتف غير صالح");
        }
        $this->phone = $phone;
        return $this;
    }

    // دوال الأعمال
    public function calculateMembershipAge(): int {
        $regDate = new \DateTime($this->registrationDate);
        $today = new \DateTime();
        $interval = $regDate->diff($today);
        return $interval->days;
    }

    public function getMembershipAgeFormatted(): string {
        $days = $this->calculateMembershipAge();
        
        if ($days < 30) {
            return "$days يوم";
        } elseif ($days < 365) {
            $months = floor($days / 30);
            return "$months شهر";
        } else {
            $years = floor($days / 365);
            $remainingMonths = floor(($days % 365) / 30);
            return "$years سنة و $remainingMonths شهر";
        }
    }

    public function activate(): self {
        $this->isActive = true;
        $this->setUpdatedAt();
        return $this;
    }

    public function deactivate(): self {
        $this->isActive = false;
        $this->setUpdatedAt();
        return $this;
    }

    public function addOrder(float $amount): self {
        $this->totalOrders++;
        $this->totalSpent += $amount;
        $this->setUpdatedAt();
        return $this;
    }

    public function getAverageOrderValue(): float {
        if ($this->totalOrders === 0) {
            return 0.0;
        }
        return round($this->totalSpent / $this->totalOrders, 2);
    }

    public function getLoyaltyLevel(): string {
        if ($this->totalSpent >= 10000) {
            return "مميز";
        } elseif ($this->totalSpent >= 5000) {
            return "ذهبي";
        } elseif ($this->totalSpent >= 1000) {
            return "فضي";
        } else {
            return "عادي";
        }
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'registration_date' => $this->registrationDate,
            'membership_age_days' => $this->calculateMembershipAge(),
            'membership_age_formatted' => $this->getMembershipAgeFormatted(),
            'is_active' => $this->isActive,
            'total_orders' => $this->totalOrders,
            'total_spent' => $this->totalSpent,
            'average_order_value' => $this->getAverageOrderValue(),
            'loyalty_level' => $this->getLoyaltyLevel(),
            'created_at' => $this->getCreatedAt(),
            'updated_at' => $this->getUpdatedAt()
        ];
    }
}