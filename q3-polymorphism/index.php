<?php
require_once 'Payment.php';

function checkout(Payment $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf('Payment of GHS %.2f processed (fee: GHS %.2f)', $amount, $fee);
}

/** @var Payment[] $methods */
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4532015112830366'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '233201234567');
} catch (InvalidArgumentException $e) {
    echo "Validation error: {$e->getMessage()}\n";
    
}
