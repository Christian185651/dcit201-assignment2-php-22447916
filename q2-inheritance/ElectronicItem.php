<?php
// Name: Gbli Christian Tetteh
// Student ID: 22447916
// Question 2: Inheritance

require_once "Product.php";

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Extend parent summary
    public function getSummary(): string
    {
        return parent::getSummary() .
               " | Warranty: " . $this->warrantyMonths .
               " months";
    }
}