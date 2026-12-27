<?php
declare(strict_types=1);
// Name: Gbli Christian Tetteh
// Student ID: 22447916
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    // Return product SKU
    final public function getSku(): string
    {
        return $this->sku;
    }

    // Return product price
    final public function getPrice(): float
    {
        return $this->price;
    }

    // Return product summary
    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku .
               ") - GHS " . number_format($this->price, 2);
    }

    // Apply discount to product
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= $this->price * ($percent / 100);
    }
}