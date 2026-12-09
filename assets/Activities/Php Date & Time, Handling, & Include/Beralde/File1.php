<?php
$file = fopen("students.txt", "r");
echo nl2br(fread($file, filesize("students.txt")));
fclose($file);
?>
