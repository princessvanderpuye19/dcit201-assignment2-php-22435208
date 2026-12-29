<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 2 (Inheritance)
 */

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = '2026-12-29';

$drink = new FoodItem('Carbonated Drink', 18.50, 'FD-101', '2026-11-15');
$sweet = new FoodItem('Chocolate Bar', 120.00, 'FD-001', '2027-06-30');
$iron = new ElectronicItem('Electric Iron', 250.00, 'EL-204', 12);
$phone = new SmartPhone('Samsung Galaxy A65', 4500.00, 'SP-309', 24, 128);

echo $drink->getSummary() . "\n";
echo $sweet->getSummary() . "\n";
echo $iron->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Carbonated Drink expired? " . ($drink->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Chocolate Bar expired? " . ($sweet->isExpired($today) ? 'Yes' : 'No') . "\n\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount:\n" . $phone->getSummary() . "\n\n";

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
