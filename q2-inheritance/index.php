<?php
declare(strict_types=1);
// Name: Gbli Christian Tetteh
// Student ID: 22447916
// Question 2: Testing

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "<pre>";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-06-15"
);

$food2 = new FoodItem(
    "Milo 400g",
    65.00,
    "FD-002",
    "2027-12-31"
);

// Create electronic item
$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3200.00,
    "SP-001",
    12,
    128
);

// Display product summaries
echo "PRODUCT SUMMARIES\n\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\nFOOD EXPIRY TEST\n\n";

$today = "2026-12-25";

echo "Jasmine Rice expired? ";
var_dump($food1->isExpired($today));

echo "Milo expired? ";
var_dump($food2->isExpired($today));

// Apply discount
echo "\nSMARTPHONE DISCOUNT TEST\n\n";

echo "Before Discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "\nAfter 10% Discount:\n";
echo $phone->getSummary() . "\n";

// Test inherited methods
echo "\nINHERITED METHODS\n\n";

echo "Phone SKU: " . $phone->getSku() . "\n";
echo "Phone Price: GHS " . $phone->getPrice() . "\n";

// Test inheritance
echo "\nINHERITANCE TEST\n\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Immediate Parent Class: ";
echo get_parent_class($phone) . "\n";

// Test invalid discount
echo "\nINVALID DISCOUNT TEST\n\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "</pre>";