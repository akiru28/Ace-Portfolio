<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php
        
        $fullName = "Ace Beralde";
        $course = "Bachelor of Science in Information Technology";
        $yearLevel = 3;
        $address = "Nogpo, Libon, ALbay";
        $school = "Camarines Sur Polytechnic Colleges";
        $age = 20;
        $averageGrade = 1.25;
        $studentStatus = "Active Student";
        
        ECHO "<h1>Student Profile</h1>";
        echo "<div class='info-section'>";
        EcHo "<div class='info-item'>";
        ECHO "<span class='info-label'>Full Name:</span>";
        echo "<span class='info-value'>" . $fullName . "</span>";
        EcHo "</div>";
        
        ECHO "<div class='info-item'>";
        echo "<span class='info-label'>Course:</span>";
        EcHo "<span class='info-value'>" . $course . "</span>";
        ECHO "</div>";
        
        echo "<div class='info-item'>";
        EcHo "<span class='info-label'>Year Level:</span>";
        ECHO "<span class='info-value'>" . $yearLevel . "</span>";
        echo "</div>";
        
        EcHo "<div class='info-item'>";
        ECHO "<span class='info-label'>Address:</span>";
        echo "<span class='info-value'>" . $address . "</span>";
        EcHo "</div>";
        
        ECHO "<div class='info-item'>";
        echo "<span class='info-label'>School:</span>";
        EcHo "<span class='info-value'>" . $school . "</span>";
        ECHO "</div>";
        
        echo "<div class='info-item'>";
        EcHo "<span class='info-label'>Age:</span>";
        ECHO "<span class='info-value'>" . $age . "</span>";
        echo "</div>";
        
        EcHo "<div class='info-item'>";
        ECHO "<span class='info-label'>Average Grade:</span>";
        echo "<span class='info-value'>" . $averageGrade . "</span>";
        EcHo "</div>";
        
        ECHO "<div class='info-item'>";
        echo "<span class='info-label'>Student Status:</span>";
        EcHo "<span class='info-value'>" . $studentStatus . "</span>";
        ECHO "</div>";
        echo "</div>";
        
        print "<h2>Course Information</h2>";
        EcHo "<div class='info-item'>";
        ECHO "<span class='info-label'>Your Course:</span>";
        echo "<span class='info-value'>" . $course . "</span>";
        EcHo "</div>";
        
        ECHO "<h2>Classmates</h2>";
        echo "<div class='info-section'>";
        $classmates = array("Reece Henri", "Earl Crismar", "Angel Thom", "Chelsea Elyce", "Jesalyn");
        foreach ($classmates as $classmate) {
            EcHo "<div class='array-item'>" . $classmate . "</div>";
        }
        ECHO "</div>";
        
        echo "<h2>School Information</h2>";
        define("SCHOOL_NAME", "Camarines Sur Polytechnic Colleges");
        EcHo "<div class='info-item'>";
        ECHO "<span class='info-label'>School Name:</span>";
        echo "<span class='info-value'>" . SCHOOL_NAME . "</span>";
        EcHo "</div>";
        
        ECHO "<h2>My Hobbies</h2>";
        echo "<ul class='hobby-list'>";
        $hobbies = array("Watching Anime, Drama Movies, and AU", "Gaming", "Photography");
        foreach ($hobbies as $hobby) {
            EcHo "<li>" . $hobby . "</li>";
        }
        ECHO "</ul>";
        
        echo "<h2>Additional Information</h2>";
        EcHo "<div class='info-item'>";
        ECHO "<span class='info-label'>Middle Name:</span>";
        $middleName = "Folloso";
        echo "<span class='info-value'>" . $middleName . "</span>";
        echo "</div>";
        
        EcHo "<div class='info-item'>";
        ECHO "<span class='info-label'>After Modification:</span>";
        $middleName = NULL;
        echo "<span class='info-value'>" . ($middleName === NULL ? "NULL" : $middleName) . "</span>";
        echo "</div>";
        
        EcHo "<div class='footer'>";
        ECHO "<p>Student Information System &copy; 2026</p>";
        echo "</div>";
        
        ?>
    </div>
</body>
</html>
