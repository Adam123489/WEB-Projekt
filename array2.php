<?php
$product = [
    "Název" => "Deska",
    "Kategorie" => "Hudba",
    "Cena" => "100 Kč",
    "Skladem" => "5 ks"
];

echo "<table border='1'>";
foreach ($product as $key => $value) {
    echo "<tr><th>$key</th><td>$value</td></tr>";
}
echo "</table>";

$coupons = [
    "LETO20",
    "STUDENT15",
    "VIP50"
];
$enteredCoupon = "STUDENT15";
if (in_array("STUDENT15", $coupons)) {
    echo "Kód STUDENT15 je platný.<br>";
}

sort($coupons);
echo "Dostupné kódy: " . implode(", ", $coupons);

$points = [12, 18, 25, 30];
foreach ($points as $point) {
    echo "Body: $point<br>";
}
echo "Poslední hodnota: " . $points[4];
