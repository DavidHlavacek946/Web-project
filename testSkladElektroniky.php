$prices = [450, 1200, 320, 2500, 890, 1500, 3100];

$prices[] = 950;
echo"Celkový počet položek :". count($prices). "<br>";
echo "<p>" .$prices[0]."</p>"."<br>";
echo "<p>" .$prices[7]."</p>"."<br>";

$vsechnypolozkycena = 0;
for ($i = 0; $i < 8 ; $i++) {

    $vsechnypolozkycena += $prices[$i];
echo $i. "<br>";
if ($prices[$i] < 500 ) {
    Echo"Levné položky: " . $prices[$i]. "<br>";

}elseif ($prices[$i] >= 500 && $prices[$i] <= 1999 ) {
Echo "Střední třída: " . $prices[$i]. "<br>";
} elseif ($prices[$i] >= 2000) {
    echo "Prémiová třída: " . $prices[$i]. "<br>";
}
}
$max = 0;
$pocetpolozekvcenovemrozmezi = 0;
$pocetpolozek = 0;
echo"Cena všech položek: ". $vsechnypolozkycena. "Kč". "<br>" ;
foreach ($prices as $price) {
echo"Zaokrouhlená čísla: ". (round($price ,2))."<br>";
if ($price > $max) {
    $max = $price;
}
if ($price >= 500 && $price <= 1500) {
    $pocetpolozekvcenovemrozmezi++;
}
if ($price % 100 == 0) {
    $pocetpolozek++;

}


}
echo"<ul>". "Nejvyšší cena :".$max."</ul>"."<br>";
echo"<ul>"."Počet položek v cenovém rozmezí 500 - 1500 : ". $pocetpolozekvcenovemrozmezi ."</ul>"."<br>";
echo"Počet položek dělitelná 100 beze zbytku: " . $pocetpolozek . "<br>";

$pocetpolozek = 7;
do{
    echo $prices[$pocetpolozek]. " | ";
    $pocetpolozek--;
}
while ($pocetpolozek > -1);
