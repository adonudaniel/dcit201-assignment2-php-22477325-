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


