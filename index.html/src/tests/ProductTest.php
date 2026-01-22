<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Product;

class ProductTest extends TestCase {
    public function testProductCreation() {
        $product = new Product("لابتوب", 3500.00, 10, "LAP001");
        
        $this->assertEquals("لابتوب", $product->name);
        $this->assertEquals(3500.00, $product->getOriginalPrice());
        $this->assertEquals(10, $product->quantity);
        $this->assertTrue($product->isInStock());
    }

    public function testDiscountCalculation() {
        $product = new Product("لابتوب", 1000.00, 10, "LAP001");
        $product->setDiscountPercentage(20);
        
        $this->assertEquals(800.00, $product->getPriceAfterDiscount(1000));
        $this->assertEquals(200.00, $product->calculateDiscountAmount(1000));
    }

    public function testQuantityManagement() {
        $product = new Product("لابتوب", 3500.00, 10, "LAP001");
        
        $product->decreaseQuantity(5);
        $this->assertEquals(5, $product->quantity);
        
        $product->increaseQuantity(3);
        $this->assertEquals(8, $product->quantity);
    }

    public function testInvalidPrice() {
        $this->expectException(\InvalidArgumentException::class);
        new Product("لابتوب", -100, 10, "LAP001");
    }

    public function testToString() {
        $product = new Product("لابتوب", 1000.00, 5, "LAP001");
        $product->setDiscountPercentage(10);
        
        $string = (string) $product;
        $this->assertStringContainsString("لابتوب", $string);
        $this->assertStringContainsString("900.00", $string);
    }
}