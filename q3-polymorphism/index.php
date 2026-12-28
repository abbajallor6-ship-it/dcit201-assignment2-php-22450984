<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 3: Polymorphism Testing

declare(strict_types=1);

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(
    PaymentMethod $method,
    float $amount
): string {
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Payment: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "===== QUESTION 3: POLYMORPHISM =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTotal Fees: GHS "
    . number_format($totalFees, 2) . "\n";

echo "\nTesting Invalid Mobile Money Number:\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

    echo $invalidPayment->getName();

} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}