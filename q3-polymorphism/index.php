<?php
declare(strict_types=1);
// Mershack Ababio Eyiram | 22451353 | Q3
require __DIR__ . '/Payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567890123456'),
    new CashPayment(),
    new BankTransfer('Ghana Bank'),
];
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.0) . PHP_EOL;
    $totalFees += $method->getFee(200.0);
}
printf("Total fees: GHS %.2f\n", $totalFees);
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Invalid phone rejected: ' . $e->getMessage() . PHP_EOL;
}
