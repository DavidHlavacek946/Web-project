<?php


$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;


echo "Počet žáků: " . count($points) . "<br>";


echo "První výsledek: " . $points[0] . " bodů<br>";
echo "Poslední výsledek: " . $points[count($points) - 1] . " bodů<br>";




echo "<h3>Seznam výsledků:</h3>";
echo "<ol>";

foreach ($points as $point) {
    echo "<li>$point bodů</li>";
}

echo "</ol>";



$sum = 0;

foreach ($points as $point) {
    $sum += $point;
}









