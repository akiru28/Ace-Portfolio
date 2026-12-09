<?php
$file = fopen("names.txt", "a");
fwrite($file, "Mickey Mouse\n");
fwrite($file, "Minnie Mouse\n");
fclose($file);

echo "New names were appended to names.txt. Open it to check its contents.";
?>
