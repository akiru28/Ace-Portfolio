<?php
// Problem 4: Infinity and NaN

$x = 1.9e411;
$y = acos(8);

echo "Is \$x infinite? " . (is_infinite($x) ? "Yes" : "No") . "<br>";
echo "Is \$y NaN? " . (is_nan($y) ? "Yes" : "No") . "<br>";
?>
