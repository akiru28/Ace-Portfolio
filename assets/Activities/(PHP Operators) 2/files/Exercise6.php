<?php
// Problem 6: Random Numbers and Min/Max

$randomNumber = rand(1, 100);
echo "Random number: " . $randomNumber . "<br>";

$numbers = [5, 10, -3, 45, 100, 0];
echo "Minimum: " . min($numbers) . "<br>";
echo "Maximum: " . max($numbers) . "<br>";
?>
