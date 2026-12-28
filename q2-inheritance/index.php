<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 2: Inheritance Testing

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== QUESTION 2: INHERITANCE =====\n\n";

$today = date('Y-m-d');

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-12-01"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-12-31"
);

$electronic = new ElectronicItem(
    "Bluetooth Speaker",
    350.00,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    4500.00,
    "SP-001",
    24,
    256
);

echo "Product Summaries:\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nChecking Food Expiry Dates:\n";

echo "Rice expired? ";
echo $food1->isExpired($today) ? "Yes\n" : "No\n";

echo "Milk expired? ";
echo $food2->isExpired($today) ? "Yes\n" : "No\n";

echo "\nApplying 10% Discount to Smartphone:\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

echo "\nInheritance Checks:\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "Direct Parent Class: "
    . get_parent_class($phone) . "\n";

echo "Phone SKU: " . $phone->getSku() . "\n";

echo "Phone Price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";