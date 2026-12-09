<?php

$hobbies = ["Videography", "Gaming", "Programming", "Photography", "Drawing"];

echo "My Hobbies:<br>";

foreach ($hobbies as $hobby) {
    echo $hobby . "<br>";
}

echo "<br>";

echo "Total Hobbies: " . count($hobbies) . "<br>";

echo "First Hobby: " . $hobbies[0] . "<br>";
echo "Last Hobby: " . $hobbies[count($hobbies) - 1] . "<br>";
?>
