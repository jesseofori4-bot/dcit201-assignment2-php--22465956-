<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q2 (Inheritance)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27';

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2026-01-15');
$freshFood   = new FoodItem('Fresh Milk 1L', 28.0, 'FD-002', '2027-03-10');
$electronics = new ElectronicItem('Desk Lamp', 250.0, 'EL-010', 12);
$phone       = new SmartPhone('Galaxy A55', 4200.0, 'PH-101', 24, 256);

echo $expiredFood->getFoodSummary() . "\n";
echo $freshFood->getFoodSummary() . "\n";
echo $electronics->getElectronicSummary() . "\n";
echo $phone->getPhoneSummary() . "\n\n";

echo "Expired food check: " . ($expiredFood->isExpired($today) ? 'EXPIRED' : 'VALID') . "\n";
echo "Fresh food check: " . ($freshFood->isExpired($today) ? 'EXPIRED' : 'VALID') . "\n\n";

$phone->applyDiscount(10.0);
echo "Phone after 10% discount: " . $phone->getPhoneSummary() . "\n\n";

var_dump([
    'instanceof Product' => $phone instanceof Product,
    'parent_class'       => get_parent_class($phone),
]);

try {
    $phone->applyDiscount(150.0);
} catch (Throwable $e) {
    echo "Invalid discount rejected: " . $e->getMessage() . "\n";
}