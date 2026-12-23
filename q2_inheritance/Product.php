<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 1
declare(strict_types=1);

class Product {
    public function __construct(protected string $name, protected float $price, private string $sku) {}

    final public function getSku(): string {
        return $this->sku;
    }
    final public function getPrice(): float {
        return $this->price;
    }

             public function getSummary(): string {
        return sprintf("%s (%s) - GHS $%.2f", $this->name, $this->getSku(), $this->getPrice());
    }
    final public function applyDiscount(float $percent): void {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount percent must be between 0 and 100.");
        }
        $discountAmount = $this->price * ($percent / 100);
        $this->price -= $discountAmount;
    }
}

