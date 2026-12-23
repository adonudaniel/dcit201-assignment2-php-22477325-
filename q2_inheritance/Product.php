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
class FoodItem extends Product {
    public function __construct(string $name, float $price, string $sku, private string $expiryDate) {
        $date = DateTime::createFromFormat('Y-m-d', $expiryDate);
        if (!$date || $date->format("Y-m-d") !==$expiryDate) {
            throw new InvalidArgumentException("Expiry Date must be in the format Y-m-d e.g. 2027-01-01");
        }
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool {
        return $this->expiryDate < $today;
    }
     public function getSummary(): string {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
    public function getSku(): string {
    return "Testing";
}
}
class ElectronicItem extends Product{
     public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths ){
        parent::__construct($name, $price, $sku);
     } 
      public function getSummary(): string {
        return parent::getSummary() . "-Warranty: " . $this->warrantyMonths . "months";
}
}
class SmartPhone extends ElectronicItem {
     public function __construct(string $name, float $price, string $sku, int $warrantyMonths ,protected int $storageGB){
        parent::__construct($name, $price, $sku, $warrantyMonths);
     }
    public function getSummary(): string {
        return parent::getSummary() . "-Storage: " . $this->storageGB . "GB";
    }

}