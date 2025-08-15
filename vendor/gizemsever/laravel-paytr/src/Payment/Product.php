<?php
/**
 * @author Gizem Sever <gizemsever68@gmail.com>
 */
namespace Gizemsever\LaravelPaytr\Payment;

class Product
{
    protected $name;
    protected $price;
    protected $quantity;

    // Constructor to initialize the product
    public function __construct(string $name, float $price, int $quantity)
    {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    // Getter for the name
    public function getName(): string
    {
        return $this->name;
    }

    // Getter for the price
    public function getPrice(): float
    {
        return $this->price;
    }

    // Getter for the quantity
    public function getQuantity(): int
    {
        return $this->quantity;
    }
}
