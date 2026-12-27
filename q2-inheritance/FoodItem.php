<?php
declare(strict_types=1);
// Name: Gbli Christian Tetteh
// Student ID: 22447916
// Question 2: Inheritance

require_once "Product.php";

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Check whether food has expired
    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    // Extend parent summary
    public function getSummary(): string
    {
        return parent::getSummary() .
               " | Expiry Date: " . $this->expiryDate;
    }
}