<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Cart;

class CartTest extends TestCase
{
    public function testCanAddItemToCart(): void
    {
        $cart = new Cart();

        $cart->addItem('Prece', 10.00, 2);

        $this->assertCount(1, $cart->getItems());
        $this->assertSame(2, $cart->getItemCount());
    }

    public function testTotalIsCalculatedCorrectly(): void
    {
        $cart = new Cart();

        $cart->addItem('Prece 1', 10.00, 2);
        $cart->addItem('Prece 2', 5.00, 1);

        $this->assertEquals(25.00, $cart->getTotal());
    }

    public function testCannotAddItemWithZeroPrice(): void
    {
        $cart = new Cart();

        $cart->addItem('Prece', 0.00, 1);

        $this->assertCount(0, $cart->getItems());
    }

    public function testCannotAddItemWithZeroQuantity(): void
    {
        $cart = new Cart();

        $cart->addItem('Prece', 10.00, 0);

        $this->assertCount(0, $cart->getItems());
    }

    public function testCannotAddItemWithNegativeQuantity(): void
    {
        $cart = new Cart();

        $cart->addItem('Prece', 10.00, -1);

        $this->assertCount(0, $cart->getItems());
    }
}
