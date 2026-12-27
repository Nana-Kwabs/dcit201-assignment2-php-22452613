<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 2: Inheritance in PHP

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== Q2: Campus Shop Products Test ===\n\n";

$today = "2026-12-24";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-15");
$milk = new FoodItem("Evaporated Milk", 18.50, "FD-002", "2026-10-01");
$kettle = new ElectronicItem("Electric Kettle", 250.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A55", 4500.00, "SP-201", 24, 256);

echo $rice->getSummary() . "\n";
echo "Is {$rice->getSku()} expired on {$today}? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n\n";

echo $milk->getSummary() . "\n";
echo "Is {$milk->getSku()} expired on {$today}? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n\n";

echo $kettle->getSummary() . "\n\n";

echo "Before discount:\n" . $phone->getSummary() . "\n";
$phone->applyDiscount(10);
echo "After 10% discount:\n" . $phone->getSummary() . "\n\n";

// Verify inheritance hierarchy
echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Direct parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
