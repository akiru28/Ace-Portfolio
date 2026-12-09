<?php
// Problem 4: Increment and Decrement Operators
$count = 100;
echo "Initial count: " . $count . "<br>";

echo "Pre-increment: " . (++$count) . "<br>";   // 101

$temp = $count++;
echo "Post-increment: " . $temp . " (after increment: " . $count . ")<br>"; // 101 (102)

echo "Pre-decrement: " . (--$count) . "<br>";    // 101

$temp = $count--;
echo "Post-decrement: " . $temp . " (after decrement: " . $count . ")<br>"; // 101 (100)
?>
