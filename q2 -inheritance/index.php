<?php
declare(strict_types=1);

//Nana Kwame Oware Gyekye - 22492333 question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/Smartphone.php';

$expiredFood = new FoodItem('Milk', 5.00, 'FD-001', '2020-01-01');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2099-12-31');
$electronic = new ElectronicItem('Laptop', 4500.00, 'EL-001', 24);
$phone = new SmartPhone('Phone', 2500.00, 'EL-002', 12, 256);

foreach ([$expiredFood, $freshFood, $electronic, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
echo 'Milk expired: ' . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo 'Rice expired: ' . ($freshFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

$phone->applyDiscount(10.0);
echo 'Phone after discount: ' . $phone->getSummary() . PHP_EOL;

echo 'Phone direct parent: ' . get_parent_class($phone) . PHP_EOL;
echo 'Phone is a Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;