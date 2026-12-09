<?php
// Problem 1: String Manipulation

$sentence = "   Welcome to PHP Programming!   ";

$trimmed = trim($sentence);
$upper = strtoupper($trimmed);
$lower = strtolower($trimmed);
$wordCount = str_word_count($trimmed);

echo "Original: " . $sentence . "<br>";
echo "Trimmed: " . $trimmed . "<br>";
echo "Uppercase: " . $upper . "<br>";
echo "Lowercase: " . $lower . "<br>";
echo "Word Count: " . $wordCount . "<br>";
?>
