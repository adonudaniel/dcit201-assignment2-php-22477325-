<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 1
declare(strict_types=1);
enum Network: string 
{
    Case MTN = 'MTN';
    case Telecel ='Telecel';
    case AirtelTigo = 'AirtelTigo';
}
// interface
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
// creating classes
class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $this->phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);
        return 'XXXXXXXXXXXX' . $lastFour;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return $this->bankName;
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
function checkout(PaymentMethod $method, float $amount): string
{
    $name = $method->getName();
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Payment Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $name,
        $fee,
        $total
    );
}



