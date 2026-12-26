<?php
declare(strict_types=1);
// Mershack Ababio Eyiram | 22451353 | Q2
require __DIR__ . '/FoodItem.php';
require __DIR__ . '/SmartPhone.php';

$expired = new FoodItem('Milk', 18, 'FD-001', '2026-01-01');
$fresh = new FoodItem('Jasmine Rice 5kg', 120, 'FD-002', '2027-12-31');
$electronic = new ElectronicItem('Headphones', 250, 'EL-001', 12);
$phone = new SmartPhone('Campus Phone', 1500, 'EL-002', 24, 128);
foreach ([$expired, $fresh, $electronic, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}
$today = '2026-12-25';
echo 'Milk expired: ' . ($expired->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo 'Rice expired: ' . ($fresh->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
$phone->applyDiscount(10);
echo 'Discounted: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone parent: ' . get_parent_class($phone) . PHP_EOL;
