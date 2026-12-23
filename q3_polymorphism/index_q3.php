<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 3
declare(strict_types=1);
require_once "Payment.php";
$amount = 200.00;

// 1. Puting one of each payment method in an array
$methods = [
    new MobileMoney(Network::MTN, '0593674189'),
    new CardPayment('4532015112830366'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

// 2. Calling checkout() on each for GHS 200 and accumulate the  totall of all the fees
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

// 3. Print the total of all the fees
echo sprintf("Total Fees: GHS %.2f", $totalFees) . "\n" . "\n";

// 4. Use try/catch to show an invalid mobile money number is rejected
try {
    $invalidMomo = new MobileMoney(Network::Telecel, '456789678');
} catch (InvalidArgumentException $e) {
    echo "Rejected invalid Mobile Money number: " . $e->getMessage() . "\n";
}
