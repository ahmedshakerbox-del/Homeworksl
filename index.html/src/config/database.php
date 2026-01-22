<?php

namespace App\Config;

class Database {
    private static $instance = null;
    private $data = [
        'products' => [],
        'customers' => [],
        'orders' => []
    ];

    private function __construct() {}

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function saveProduct($product): void {
        $this->data['products'][$product->id] = $product->toArray();
    }

    public function getProduct($id) {
        return $this->data['products'][$id] ?? null;
    }

    public function getAllProducts(): array {
        return $this->data['products'];
    }

    public function saveCustomer($customer): void {
        $this->data['customers'][$customer->id] = $customer->toArray();
    }

    public function getCustomer($id) {
        return $this->data['customers'][$id] ?? null;
    }

    public function saveOrder($order): void {
        $this->data['orders'][$order->orderNumber] = $order->toArray();
    }

    public function getOrder($orderNumber) {
        return $this->data['orders'][$orderNumber] ?? null;
    }

    public function getData(): array {
        return $this->data;
    }
}