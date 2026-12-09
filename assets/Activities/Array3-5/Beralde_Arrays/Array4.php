<?php

$grades = [85, 72, 90, 68, 78];

$studentNumber = 1;

foreach ($grades as $grade) {
    if ($grade >= 75) {
        $remark = "Passed";
    } else {
        $remark = "Failed";
    }

    echo "Student " . $studentNumber . ": " . $grade . " - " . $remark . "<br>";
    $studentNumber++;
}
?>
