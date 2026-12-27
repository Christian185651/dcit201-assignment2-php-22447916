<?php
// Name: GBLI CHRISTIAN TETTEH
// Student ID:22447916
declare(strict_types=1);
require_once "PaymentMethod.php";

// Checkout function
function checkout(PaymentMethod $method, float $amount): string {

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2) .
           "\nPayment Method: " . $method->getName() .
           "\nFee: GHS " . number_format($fee, 2) .
           "\nTotal: GHS " . number_format($total, 2);
}

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$amount = 200.00;
$totalFees = 0.0;

// Test each payment method
foreach ($payments as $payment) {

    echo checkout($payment, $amount);
    echo "\n--------------------------\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "Total Fees: GHS " . number_format($totalFees, 2);

// Test invalid mobile money number
echo "\n\nTesting Invalid Mobile Money Number:\n";

try {
    $invalid = new MobileMoney(Network::MTN, "12345");

    echo checkout($invalid, 200);

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage();
}