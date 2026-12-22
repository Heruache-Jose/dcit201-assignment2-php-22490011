<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 2: Inheritance

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "PRODUCT INHERITANCE TESTS\n\n";

// Creating two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-12-15"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-06-30"
);

// Creating an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    24
);

// Creating a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3200.00,
    "SP-001",
    12,
    256
);

// Displaying product summaries
echo "PRODUCT SUMMARIES\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Testing expiry dates
echo "EXPIRY TESTS\n";
echo "Jasmine Rice expired: "
    . ($food1->isExpired("2026-12-22") ? "Yes" : "No") . "\n";

echo "Milk Powder expired: "
    . ($food2->isExpired("2026-12-22") ? "Yes" : "No") . "\n\n";

// Applying discount to smartphone
echo "SMARTPHONE DISCOUNT\n";
echo "Before discount: " . $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount: " . $phone->getSummary() . "\n\n";

// Testing inheritance
echo "INHERITANCE TESTS\n";

echo "SmartPhone is a Product: "
    . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "SmartPhone parent class: "
    . get_parent_class($phone) . "\n";

echo "ElectronicItem is a Product: "
    . ($electronic instanceof Product ? "Yes" : "No") . "\n";