<?php
// Problem 3: Checking Number Types

$a = 100;
$b = 25.75;
$c = "500";

echo "Is \$a an integer? " . (is_int($a) ? "Yes" : "No") . "<br>";
echo "Is \$b a float? " . (is_float($b) ? "Yes" : "No") . "<br>";
echo "Is \$c numeric? " . (is_numeric($c) ? "Yes" : "No") . "<br>";

$sum = $a + (int)$c;
echo "\$a + (int)\$c = " . $sum . "<br>";
?>
