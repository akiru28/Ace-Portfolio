<?php
// Problem 8: Conditional Assignment Operators
$user = "";
$default = "Guest123";

// Ternary operator: assign default if $user is empty
$resultTernary = !empty($user) ? $user : $default;
echo "Using Ternary: " . $resultTernary . "<br>";

// Null coalescing operator: assign default if $user is null
$user2 = null;
$resultNullCoalescing = $user2 ?? $default;
echo "Using Null Coalescing: " . $resultNullCoalescing . "<br>";
?>
