<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 1
declare(strict_types=1);
require_once "Product.php";
$today = "2026-12-20";
//food items- one expired and one not expired
$spaghetti = new FoodItem("Oba Spaghetti", 140.00, "OS-002", "2027-01-16");
$milk = new FoodItem("Ideal Milk", 200.00, "IM-004", "2026-12-18");

$watch = new ElectronicItem("Smart Watch360" , 210.00, "EW-0011", 9);
$phone = new SmartPhone("Tecno Spark 40", 5400.00, "ST-0890", 12, 512);
//printing each summaary
echo $spaghetti->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $watch->getSummary() . "\n";
echo $phone->getSummary() . "\n";
//Check Expiry
echo "Spaghetti Expired?" . ($spaghetti->isExpired($today)?"Yes" : "No") ."\n";
echo "Milk Expired?" . ($milk->isExpired($today)? "Yes" : "No"). "\n";
//Discount to phone
$phone->applyDiscount(20);
echo "After 20percent discount ". "\n";
echo $phone->getSummary(); 
//showing smartphone is a product
echo "is SmartPhone instanceof Product?" . ($phone instanceof Product? "Yes":"No")."\n";
echo "The Parent class of SmartPhone is : " .get_parent_class($phone)."\n";

