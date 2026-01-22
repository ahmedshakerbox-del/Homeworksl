<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Customer;

class CustomerTest extends TestCase {
    public function testCustomerCreation() {
        $customer = new Customer("أحمد محمد", "ahmed@example.com");
        
        $this->assertEquals("أحمد محمد", $customer->name);
        $this->assertEquals("ahmed@example.com", $customer->email);
        $this->assertTrue($customer->isActive);
    }

    public function testInvalidEmail() {
        $this->expectException(\InvalidArgumentException::class);
        new Customer("أحمد", "invalid-email");
    }

    public function testMembershipAge() {
        $customer = new Customer("أحمد", "ahmed@test.com");
        
        // اختبار أن عمر العضوية ليس سالباً
        $this->assertGreaterThanOrEqual(0, $customer->calculateMembershipAge());
    }

    public function testOrderStatistics() {
        $customer = new Customer("أحمد", "ahmed@test.com");
        
        $customer->addOrder(1000);
        $customer->addOrder(2000);
        
        $this->assertEquals(2, $customer->totalOrders);
        $this->assertEquals(3000, $customer->totalSpent);
        $this->assertEquals(1500, $customer->getAverageOrderValue());
    }
}