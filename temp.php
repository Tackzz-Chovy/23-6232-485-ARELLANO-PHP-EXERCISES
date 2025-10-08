<?php
echo "<h2>PHP EXERCISES</h2>";

// 1. Introduce Yourself
echo "<h3>1. Introduce Yourself</h3>";
$name = "Al John Chris";
$age = 20;
$favColor = "blue";
echo "Hi, I'm $name, I am $age years old, and my favorite color is $favColor.<br><br>";

// 2. Simple Math
echo "<h3>2. Simple Math</h3>";
$a = 10;
$b = 5;
echo "Sum: " . ($a + $b) . "<br>";
echo "Difference: " . ($a - $b) . "<br>";
echo "Product: " . ($a * $b) . "<br>";
echo "Quotient: " . ($a / $b) . "<br><br>";

// 3. Area and Perimeter of a Rectangle
echo "<h3>3. Area and Perimeter of a Rectangle</h3>";
$length = 8;
$width = 4;
$area = $length * $width;
$perimeter = 2 * ($length + $width);
echo "Area: $area<br>";
echo "Perimeter: $perimeter<br><br>";

// 4. Temperature Converter
echo "<h3>4. Temperature Converter</h3>";
$celsius = 30;
$fahrenheit = ($celsius * 9/5) + 32;
echo "$celsius °C = $fahrenheit °F<br><br>";

// 5. Swapping Variables
echo "<h3>5. Swapping Variables</h3>";
$x = 10;
$y = 20;
echo "Before Swap: x = $x, y = $y<br>";
$temp = $x;
$x = $y;
$y = $temp;
echo "After Swap: x = $x, y = $y<br><br>";

// 6. Salary Calculator
echo "<h3>6. Salary Calculator</h3>";
$basic_salary = 15000;
$allowance = 5000;
$deduction = 2000;
$net_salary = $basic_salary + $allowance - $deduction;
echo "Net Salary: ₱$net_salary<br><br>";

// 7. BMI Calculator
echo "<h3>7. BMI Calculator</h3>";
$weight = 65; // kg
$height = 1.7; // meters
$bmi = $weight / ($height * $height);
echo "Weight: {$weight}kg<br>";
echo "Height: {$height}m<br>";
echo "BMI: " . round($bmi, 2) . "<br><br>";

// 8. String Manipulation
echo "<h3>8. String Manipulation</h3>";
$sentence = "I love learning PHP programming!";
echo "Sentence: $sentence<br>";
echo "Number of Characters: " . strlen($sentence) . "<br>";
echo "Number of Words: " . str_word_count($sentence) . "<br>";
echo "Uppercase: " . strtoupper($sentence) . "<br>";
echo "Lowercase: " . strtolower($sentence) . "<br><br>";

// 9. Bank Account Simulation
echo "<h3>9. Bank Account Simulation</h3>";
$balance = 1000;
$deposit = 500;
$withdraw = 200;
$balance = $balance + $deposit - $withdraw;
echo "Starting Balance: ₱1000<br>";
echo "Deposit: ₱$deposit<br>";
echo "Withdraw: ₱$withdraw<br>";
echo "Final Balance: ₱$balance<br><br>";

// 10. Simple Grading System
echo "<h3>10. Simple Grading System</h3>";
$math = 85;
$english = 90;
$science = 88;
$average = ($math + $english + $science) / 3;

if ($average >= 90) {
    $grade = "A";
} elseif ($average >= 80) {
    $grade = "B";
} elseif ($average >= 70) {
    $grade = "C";
} elseif ($average >= 60) {
    $grade = "D";
} else {
    $grade = "F";
}

echo "Math: $math<br>";
echo "English: $english<br>";
echo "Science: $science<br>";
echo "Average: " . round($average, 2) . "<br>";
echo "Grade: $grade<br><br>";

// 11. Currency Converter
echo "<h3>11. Currency Converter</h3>";
$php_amount = 1000;
$usd_rate = 0.018; // Example rates
$eur_rate = 0.016;
$jpy_rate = 2.70;
echo "PHP Amount: ₱$php_amount<br>";
echo "₱$php_amount in USD = $" . round($php_amount * $usd_rate, 2) . "<br>";
echo "₱$php_amount in EUR = €" . round($php_amount * $eur_rate, 2) . "<br>";
echo "₱$php_amount in JPY = ¥" . round($php_amount * $jpy_rate, 2) . "<br><br>";

// 12. Travel Cost Estimator
echo "<h3>12. Travel Cost Estimator</h3>";
$distance = 150; // km
$fuel_consumption = 12; // km per liter
$fuel_price = 65; // per liter

$fuel_needed = $distance / $fuel_consumption;
$total_cost = $fuel_needed * $fuel_price;

echo "Distance: {$distance}km<br>";
echo "Fuel Consumption: {$fuel_consumption} km/l<br>";
echo "Fuel Price: ₱{$fuel_price} per liter<br>";
echo "Fuel Needed: " . round($fuel_needed, 2) . " liters<br>";
echo "Estimated Travel Cost: ₱" . round($total_cost, 2) . "<br>";
?>
