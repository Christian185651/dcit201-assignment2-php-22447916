<?php
declare(strict_types=1);
// Name: Gbli Christian Tetteh
// Student ID: 22447916
// Question 2: Inheritance

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );
    }

    // Extend ElectronicItem summary
    public function getSummary(): string
    {
        return parent::getSummary() .
               " | Storage: " . $this->storageGB . "GB";
    }
}