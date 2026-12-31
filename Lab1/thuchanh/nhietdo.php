<?php
$celsius = 37;

$fahrenheit = $celsius * 9 / 5 + 32;
$kelvin = $celsius + 273.15;

echo "<h2>Chuyển đổi nhiệt độ</h2>";
echo "<p>Nhiệt độ ban đầu: <strong>$celsius °C</strong></p>";
echo "<p>Độ Fahrenheit (F): <strong>" . number_format($fahrenheit, 2) . " °F</strong></p>";
echo "<p>Độ Kelvin (K): <strong>" . number_format($kelvin, 2) . " K</strong></p>";
?>