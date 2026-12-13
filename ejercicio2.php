<?php
class Average {
    public function calcularPromedio($a, $b, $c) {
        $promedio = ($a + $b + $c) / 3;
        echo "El promedio de $a, $b y $c es: " . $promedio . "<br>";
    }
}

$media = new Average();
$media->calcularPromedio(4, 8, 6);
