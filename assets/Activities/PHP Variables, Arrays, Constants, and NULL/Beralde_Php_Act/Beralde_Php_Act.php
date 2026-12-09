<?php

$fullName = "Ace Beralde";

$course = "Bachelor of Science in Information Technology";

$yearLevel = 3;

$address = "Nogpo, Libon, ALbay";

$school = "Camarines Sur Polytechnic Colleges";

$age = 20;

$averageGrade = 1.25;

$studentStatus = "Active Student";

ECHO "Full Name: " . $fullName . "<br>";
echo "Course: " . $course . "<br>";
EcHo "Year Level: " . $yearLevel . "<br>";
ECHO "Address: " . $address . "<br>";
echo "School: " . $school . "<br>";
EcHo "Age: " . $age . "<br>";
ECHO "Average Grade: " . $averageGrade . "<br>";
echo "Student Status: " . $studentStatus . "<br><br>";

print "Your Course: " . $course . "<br><br>";

$classmates = array("Reece Henri", "Earl Crismar", "Angel Thom", "Chelsea Elyce", "Jesalyn");
echo "Classmates:<br>";
print_r($classmates);
echo "<br>";

define("SCHOOL_NAME", "Camarines Sur Polytechnic Colleges");

echo "School Name: " . SCHOOL_NAME . "<br><br>";

$hobbies = array("Watching Anime, Drama Movies, and AU", "Gaming", "Photography");
echo "My Hobbies:<br>";
foreach ($hobbies as $hobby) {
    echo "- " . $hobby . "<br>";
}
echo "<br>";

$middleName = "Folloso";
echo "Initial Middle Name: ";
var_dump($middleName);
echo "<br>";

$middleName = NULL;
echo "After changing to NULL:<br>";
var_dump($middleName);

?>
