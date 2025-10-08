<?php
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
