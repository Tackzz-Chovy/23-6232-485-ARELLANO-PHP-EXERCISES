<?php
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
?>
