<?php

$student = [
    "Name"       => "Ace Pogi",
    "Course"     => "BSIT",
    "Year Level" => "3rd Year",
    "Age"        => 20,
    "Address"    => "Nogpo, Libon, Albay"
];

echo "Student Information:<br>";

foreach ($student as $key => $value) {
    echo $key . ": " . $value . "<br>";
}
?>