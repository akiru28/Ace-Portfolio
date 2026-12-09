<?php

$prices = [100, 250, 75, 300, 125];

$total = 0;

echo "Product Prices:<br>";

foreach ($prices as $price) {
    echo $price . "<br>";
    $total += $price;
}

echo "<br>Total: " . $total;
?>
