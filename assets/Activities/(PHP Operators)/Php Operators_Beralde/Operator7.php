<?php
// Problem 7: Array Operators
$arr1 = array("a" => "red", "b" => "green", "c" => "blue");
$arr2 = array("d" => "yellow", "e" => "orange", "f" => "purple");

$union = $arr1 + $arr2;
echo "Union: ";
echo "Array ( ";
foreach ($union as $key => $value) {
    echo "[$key] => $value ";
}
echo ")<br>";

echo "Equality: " . ($arr1 == $arr2 ? "true" : "false") . "<br>";
echo "Identity: " . ($arr1 === $arr2 ? "true" : "false") . "<br>";
?>
