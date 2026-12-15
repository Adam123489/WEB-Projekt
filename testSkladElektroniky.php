<?php
$prices = [450, 1200, 320, 2500, 890, 1500, 3100];
$prices[] = 950;

echo "<h1>Sklad elektroniky - přehled položek</h1>";
echo "<h2>1. Základní údaje</h2>";
echo "<p>Celkový počet položek: </p>" . count($prices);
echo "<p>První položka: <b>$prices[0] Kč</b> | Poslední položka: <b>$prices[7] Kč</b></p>";
echo "<h2>2. Tabulka zboží</h2>";
echo "<table border='1'>";
echo "<thead><tr><th>Položka č.</th><th>Cena (Kč)</th><th>Cenová kategorie</th><th>Poměr k maximu</th></tr>";
    for ($i = 0; $i <= 7; $i++) {
    echo "<tbody>
    <tr>
    <td>$i</td>
    <td>$prices[$i]</td>
    <td>if ($prices[$i] < 500) {
    
    }</td>
    <td></td>
    </tr>";
}

echo "<tfoot><tr><td colspan='4'><b>Celková hodnota zboží na skladě: $prices Kč</b></td></tr>";
echo "</table>";
echo "<h2>3. Statistika skladu</h2>";
echo "<ul>";
echo "<li>Průměrná cena položky: </li>";
echo "<li>Nejdražší položka: </li>" . $prices[6];
echo "<li>Počet položek v rozmezí 500- 1 500 Kč:</li>";
echo "</ul>";
echo "<h2>4. Zpětný výpis cen</h2>";


