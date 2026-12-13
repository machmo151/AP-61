<?php
class Triangle {
    private $lado1;
    private $lado2;
    private $lado3;

    public function __construct($lado1, $lado2, $lado3) {
        $this->lado1 = $lado1;
        $this->lado2 = $lado2;
        $this->lado3 = $lado3;
    }

    public function perimetro() {
        return $this->lado1 + $this->lado2 + $this->lado3;
    }

    // Fórmula de Herón: área = raíz(s * (s-a) * (s-b) * (s-c)), con s = perímetro / 2
    public function area() {
        $s = $this->perimetro() / 2;
        return sqrt($s * ($s - $this->lado1) * ($s - $this->lado2) * ($s - $this->lado3));
    }
}

$triangulo = new Triangle(3, 4, 5);
echo "Perímetro: " . $triangulo->perimetro() . "<br>";
echo "Área: " . $triangulo->area() . "<br>";
