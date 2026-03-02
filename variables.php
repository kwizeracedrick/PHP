<?php

$age = 25;
$name = "Cedrick";
$email = "cedrick@example.com";
$pizzaPrice = 10.99;
$quantity = 10;
$taxRate = 0.07;
$userCount = 1000;
$gpa = 3.5;
$onlineStatus = "Offline";
$employmentStatus = "Employed";
$forSale = true;


$totalWithoutTax = $pizzaPrice * $quantity;
$taxAmount = $totalWithoutTax * $taxRate;
$totalWithTax = $totalWithoutTax + $taxAmount;
$totalForOneWithTax = $pizzaPrice * (1 + $taxRate);


echo "The total price of the order is $totalWithoutTax<br>";
echo "This is $name <br>";
echo "This is my $age year old  $name<br>";
echo "I like pizza <br>";
echo "My email is $email<br>";
echo "My name is $name and I am $age years old.<br>";
echo "The price of the pizza is $<br>$pizzaPrice";
echo "You are $age years old and your email is $email<br>";
echo "There are $userCount users and the quantity is $quantity<br>";
echo "The total price is $ <br> $totalWithoutTax";
echo "You would like to order $quantity pizzas and the total price is $<br> $totalWithoutTax\n";
echo "Your GPA is $gpa<br>";
echo "Your pizza is $pizzaPrice<br>";
echo "The tax is 7%<br>";
echo "The total price with tax is $ <br>$totalForOneWithTax";
echo "The total price for $quantity pizzas with tax is $ <br>$totalWithTax";
echo "The total price for $quantity pizzas with tax is $ <br>$totalWithTax";
echo "The total price for $quantity pizzas with tax is $ <br> $totalWithTax";
echo "The total price for $quantity pizzas with tax is $ <br> $totalWithTax";

echo "Online status: $onlineStatus<br>";
echo "Employment status: $employmentStatus<br>";
echo "For sale: " . ($forSale ? "Yes" : "No") . "<br>";
echo "You have ordered $quantity pizzas and the total price with tax is <br>$totalWithTax\n";
echo "You have ordered $quantity x pizzas<br>";
echo "Your total price with tax is $totalWithoutTax<br>";
?>