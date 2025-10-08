<?php
// 8. String Manipulation
echo "<h3>8. String Manipulation</h3>";
$sentence = "I love learning PHP programming!";
echo "Sentence: $sentence<br>";
echo "Number of Characters: " . strlen($sentence) . "<br>";
echo "Number of Words: " . str_word_count($sentence) . "<br>";
echo "Uppercase: " . strtoupper($sentence) . "<br>";
echo "Lowercase: " . strtolower($sentence) . "<br><br>";
?>
