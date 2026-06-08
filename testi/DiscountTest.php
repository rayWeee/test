<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Discount;

class DiscountTest extends TestCase
{
    public function testTwentyPercentDiscountFromHundredReturnsEighty(): void
    {
        $discount = new Discount();

        $this->assertEquals(80.00, $discount->applyDiscount(100.00, 20));
    }
}
