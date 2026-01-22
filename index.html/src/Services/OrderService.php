<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;

class OrderService {
    private $orders = [];
    private $discountService;

    public function __construct(DiscountService $discountService = null) {
        $this->discountService = $discountService ?? new DiscountService();
    }

    public function createOrder(Customer $customer, array $items, array $options = []): Order {
        $order = new Order($customer, $options['shipping_address'] ?? '');
        
        if (isset($options['notes'])) {
            $order->setNotes($options['notes']);
        }
        
        if (isset($options['shipping_cost'])) {
            $order->setShippingCost($options['shipping_cost']);
        }
        
        // إضافة العناصر مع تطبيق الخصومات
        foreach ($items as $item) {
            $product = $item['product'];
            $quantity = $item['quantity'];
            
            // تطبيق خصم الكمية إذا كان متوفراً
            if ($this->discountService) {
                $product = $this->discountService->applyBulkDiscount($product, $quantity);
            }
            
            // تطبيق خصم موسمي إذا كان موجوداً
            if (isset($options['season'])) {
                $product = $this->discountService->applySeasonalDiscount($product, $options['season']);
            }
            
            // تطبيق كوبون الخصم إذا كان موجوداً
            if (isset($options['coupon'])) {
                $product = $this->discountService->applyCouponDiscount($product, $options['coupon']);
            }
            
            $order->addItem($product, $quantity);
        }
        
        $this->orders[$order->orderNumber] = $order;
        
        return $order;
    }

    public function getOrder(string $orderNumber): ?Order {
        return $this->orders[$orderNumber] ?? null;
    }

    public function cancelOrder(string $orderNumber): bool {
        $order = $this->getOrder($orderNumber);
        
        if (!$order) {
            return false;
        }
        
        if ($order->status === 'cancelled') {
            return true; // مسبقاً ملغي
        }
        
        // إرجاع المنتجات للمخزون
        foreach ($order->items as $item) {
            $item['product']->increaseQuantity($item['quantity']);
        }
        
        $order->updateStatus('cancelled');
        
        return true;
    }

    public function updateOrderStatus(string $orderNumber, string $status): bool {
        $order = $this->getOrder($orderNumber);
        
        if (!$order) {
            return false;
        }
        
        try {
            $order->updateStatus($status);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getCustomerOrders(Customer $customer): array {
        $customerOrders = [];
        
        foreach ($this->orders as $order) {
            if ($order->customer->id === $customer->id) {
                $customerOrders[] = $order;
            }
        }
        
        // ترتيب الطلبات حسب التاريخ (الأحدث أولاً)
        usort($customerOrders, function($a, $b) {
            return strtotime($b->orderDate) <=> strtotime($a->orderDate);
        });
        
        return $customerOrders;
    }

    public function getOrdersByStatus(string $status): array {
        $filteredOrders = [];
        
        foreach ($this->orders as $order) {
            if ($order->status === $status) {
                $filteredOrders[] = $order;
            }
        }
        
        return $filteredOrders;
    }

    public function calculateDailySales(string $date = null): array {
        $targetDate = $date ?: date('Y-m-d');
        $dailySales = [
            'date' => $targetDate,
            'total_orders' => 0,
            'total_revenue' => 0.0,
            'average_order_value' => 0.0,
            'orders' => []
        ];
        
        foreach ($this->orders as $order) {
            $orderDate = date('Y-m-d', strtotime($order->orderDate));
            
            if ($orderDate === $targetDate && $order->status !== 'cancelled') {
                $dailySales['total_orders']++;
                $dailySales['total_revenue'] += $order->calculateTotal();
                $dailySales['orders'][] = [
                    'order_number' => $order->orderNumber,
                    'customer' => $order->customer->name,
                    'total' => $order->calculateTotal(),
                    'status' => $order->status
                ];
            }
        }
        
        if ($dailySales['total_orders'] > 0) {
            $dailySales['average_order_value'] = 
                $dailySales['total_revenue'] / $dailySales['total_orders'];
        }
        
        return $dailySales;
    }

    public function getSalesReport(\DateTime $startDate, \DateTime $endDate): array {
        $report = [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ],
            'total_orders' => 0,
            'total_revenue' => 0.0,
            'cancelled_orders' => 0,
            'by_status' => [],
            'top_customers' => [],
            'daily_sales' => []
        ];
        
        $customerSales = [];
        
        foreach ($this->orders as $order) {
            $orderDate = new \DateTime($order->orderDate);
            
            if ($orderDate >= $startDate && $orderDate <= $endDate) {
                // إحصائيات عامة
                $report['total_orders']++;
                
                if ($order->status === 'cancelled') {
                    $report['cancelled_orders']++;
                } else {
                    $report['total_revenue'] += $order->calculateTotal();
                }
                
                // الإحصائيات حسب الحالة
                $status = $order->status;
                if (!isset($report['by_status'][$status])) {
                    $report['by_status'][$status] = 0;
                }
                $report['by_status'][$status]++;
                
                // إحصائيات العملاء
                $customerId = $order->customer->id;
                if (!isset($customerSales[$customerId])) {
                    $customerSales[$customerId] = [
                        'customer' => $order->customer,
                        'total_spent' => 0.0,
                        'order_count' => 0
                    ];
                }
                
                if ($order->status !== 'cancelled') {
                    $customerSales[$customerId]['total_spent'] += $order->calculateTotal();
                    $customerSales[$customerId]['order_count']++;
                }
                
                // المبيعات اليومية
                $day = $orderDate->format('Y-m-d');
                if (!isset($report['daily_sales'][$day])) {
                    $report['daily_sales'][$day] = [
                        'date' => $day,
                        'revenue' => 0.0,
                        'orders' => 0
                    ];
                }
                
                if ($order->status !== 'cancelled') {
                    $report['daily_sales'][$day]['revenue'] += $order->calculateTotal();
                    $report['daily_sales'][$day]['orders']++;
                }
            }
        }
        
        // ترتيب أفضل العملاء
        usort($customerSales, function($a, $b) {
            return $b['total_spent'] <=> $a['total_spent'];
        });
        
        $report['top_customers'] = array_slice($customerSales, 0, 5);
        $report['daily_sales'] = array_values($report['daily_sales']);
        
        return $report;
    }

    public function getAllOrders(): array {
        return $this->orders;
    }

    public function getOrderStatistics(): array {
        $stats = [
            'total_orders' => count($this->orders),
            'by_status' => [],
            'total_revenue' => 0.0,
            'pending_orders' => 0
        ];
        
        foreach ($this->orders as $order) {
            $status = $order->status;
            
            if (!isset($stats['by_status'][$status])) {
                $stats['by_status'][$status] = 0;
            }
            $stats['by_status'][$status]++;
            
            if ($order->status !== 'cancelled') {
                $stats['total_revenue'] += $order->calculateTotal();
            }
            
            if ($order->status === 'pending') {
                $stats['pending_orders']++;
            }
        }
        
        return $stats;
    }
}