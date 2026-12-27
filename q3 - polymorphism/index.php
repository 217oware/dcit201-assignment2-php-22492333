<?php
declare(strict_types=1);

//Nana Kwame Oware Gyekye - 22492333 question 3

require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567890123456'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200.0) . PHP_EOL;
    $totalFees += $method->getFee(200.0);
}

echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::MTN, '12345');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}
