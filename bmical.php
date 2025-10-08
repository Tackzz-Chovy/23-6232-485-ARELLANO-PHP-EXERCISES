<?php
// 7. BMI Calculator
echo "<h3>7. BMI Calculator</h3>";
$weight = 65; // kg
$height = 1.7; // meters
$bmi = $weight / ($height * $height);
echo "Weight: {$weight}kg<br>";
echo "Height: {$height}m<br>";
echo "BMI: " . round($bmi, 2) . "<br><br>";
?>
