<?php
require_once 'Product.php';
$today = '2026-12-29';

$drink= new FoodItem('Evaporated Milk', 18.50, 'FD-101', '2026-11-15');
$sweet = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$iron = new ElectronicItem('Electric Kettle', 250.00, 'EL-204', 12);
$phone = new SmartPhone('Samsung Galaxy A65', 4500.00, 'SP-309', 24, 128);

echo $drink->getSummary() . "\n";
echo $sweet->getSummary() . "\n";
echo $iron->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Milk expired? " . ($drink->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Rice expired? " . ($sweet->isExpired($today) ? 'Yes' : 'No') . "\n\n";

$phone = new SmartPhone('Samsung Galaxy A65', 4500.00 * 0.90, 'SP-309', 24, 128);
echo "Phone after 10% discount:\n" . $phone->getSummary() . "\n\n";

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
