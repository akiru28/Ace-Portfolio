<?php
// Problem 5: Logical Operators
$x = (500 > 200);   // true
$y = (1000 < 300);  // false

echo "x && y : " . ($x && $y ? "true" : "false") . "<br>";
echo "x || y : " . ($x || $y ? "true" : "false") . "<br>";
echo "!x : " . (!$x ? "true" : "false") . "<br>";
$xorResult = ($x xor $y);
echo "x xor y : " . ($xorResult ? "true" : "false") . "<br>";
?>
