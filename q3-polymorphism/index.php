<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 3: Polymorphism in PHP

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "=== Q3: Checkout Payment Methods Test ===\n\n";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4532015112830366"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal Fees Across All Methods: GHS %.2f\n\n", $totalFees);

// Testing for invalid mobile money number
try {
    $invalidMomo = new MobileMoney(Network::Telecel, "241234567");
} catch (InvalidArgumentException $e) {
    echo "[PASS] Invalid mobile money number rejected: " . $e->getMessage() . "\n";
}
