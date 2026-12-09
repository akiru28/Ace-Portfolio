<?php

$students = ["Alice", "Ben", "Carla", "David", "Ella"];

echo "Student Names:<br>";

foreach ($students as $student) {
    echo $student . "<br>";
}

echo "<br>Total Students: " . count($students);
?>