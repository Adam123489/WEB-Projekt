<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
echo "<h1>Vyhodnocení písemného testu:</h1>";
echo "<h2>A - Základní údaje</h2>";
echo "<p>Celkový počet známku: </p>" . count($points);
echo "<p>Prvni vysledek: </p> $points[0] <p>bodů</p>";
echo "<p>Posledni vysledek: </p>" . $points[8] . "<h3> bodů</h3>";
echo "<br>";
echo "<h2>B - Seznam výsledků</h2>";
echo "<ol>";
foreach ($points as $point) {
    echo "<li>$point</li>";
}
echo "</ol>";
echo "<br>";
echo "<h2>C - Součet a průměr</h2>";
$sum = 0;
foreach ($points as $point) {
    $sum += $point;
    echo "<p>Celkovy pocet bodu: </p>" . "<li>$sum</li>" . "<h3> bodů</h3>";
    echo "<p>Prumerny pocet bodu: </p>" . "<li>round($sum)</li>" . "<h3> bodů</h3>";
}
echo "<br>";
echo "<h2>D – Úspěšnost žáků</h2>";
foreach ($points as $point) {
    if ($point >= 15) {
        $splnilo = $point - 2;
        echo "<p>Test splnilo (≥ 15 bodů): </p>" . "<li>$splnilo</li>" . "<h3> žáků</h3>";
    } else {
        $nesplnilo = $point - 7;
        echo "<p>Test nesplnilo (< 15 bodů): </p>" . "<li>$nesplnilo</li>" . "<h3> žáků</h3>";
    }
echo "<br>";
echo "<h2>E – Výborní a maximum</h2>";
foreach ($points as $point) {
        if ($point >= 25) {
            $vyborny = $point - 7;
            echo "<p>Počet výborných žáků (≥ 25 bodů): </p>" . "<li>$vyborny</li>" . "<h3> žáků</h3>";
            echo "<p>Počet výborných žáků (≥ 25 bodů): </p>" . "<li>$vyborny</li>" . "<h3> žáků</h3>";

        }
    }
}
