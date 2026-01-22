<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;

class OrderTest extends TestCase {
    private $product;
    private $customer;

    protected function setUp(): void {
        $this->product = new Product("لابتوب", 1000.00, 10, "LAP001");
        $this->customer = new Customer("أحمد", "ahmed@test.com");
    }

    public function testOrderCreation() {
        $order = new Order($this->customer);
        
        $this->assertStringStartsWith("ORD-", $order->orderNumber);
        $this->assertEquals("pending", $order->status);
        $this->assertSame($this->customer, $order->customer);
    }

    public function testAddItem() {
        $order = new Order($this->customer);
        $order->addItem($this->product, 2);
        
        $this->assertEquals(1, count($order->items));
        $this->assertEquals(8, $this->product->quantity); // تم خصم 2 من المخزون
    }

    public function testTotalCalculation() {
        $order = new Order($this->customer);
        $order->addItem($this->product, 2);
        
        $expectedTotal = (1000 * 2) * 1.15; // سعرين + 15% ضريبة
        $this->assertEquals($expectedTotal, $order->calculateTotal());
    }

    public function testStatusUpdate() {
        $order = new Order($this->customer);
        
        $order->updateStatus('processing');
        $this->assertEquals('processing', $order->status);
        
        $order->updateStatus('shipped');
        $this->assertEquals('shipped', $order->status);
    }

    public function testInvalidStatus() {
        $order = new Order($this->customer);
        
        $this->expectException(\InvalidArgumentException::class);
        $order->updateStatus('invalid_status');
    }
}