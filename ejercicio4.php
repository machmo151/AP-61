<?php
class Complex {
    private $real;
    private $imaginario;

    public function __construct($real, $imaginario) {
        $this->real = $real;
        $this->imaginario = $imaginario;
    }

    public function getReal() {
        return $this->real;
    }

    public function getImaginario() {
        return $this->imaginario;
    }

    // (a + bj) + (c + dj) = (a + c) + (b + d)j
    public function suma($otro) {
        return new Complex($this->real + $otro->getReal(), $this->imaginario + $otro->getImaginario());
    }

    // (a + bj) - (c + dj) = (a - c) + (b - d)j
    public function resta($otro) {
        return new Complex($this->real - $otro->getReal(), $this->imaginario - $otro->getImaginario());
    }

    // (a + bj) * (c + dj) = (ac - bd) + (ad + bc)j
    public function producto($otro) {
        $real = $this->real * $otro->getReal() - $this->imaginario * $otro->getImaginario();
        $imaginario = $this->real * $otro->getImaginario() + $this->imaginario * $otro->getReal();
        return new Complex($real, $imaginario);
    }

    // Salida con formato A + Bj
    public function mostrar() {
        if ($this->imaginario >= 0) {
            return $this->real . " + " . $this->imaginario . "j";
        } else {
            return $this->real . " - " . abs($this->imaginario) . "j";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Números complejos</title>
</head>
<body>
    <form method="post" action="ejercicio4.php">
        <h3>Primer número</h3>
        Parte real: <input type="number" name="real1" step="any" required>
        Parte imaginaria: <input type="number" name="imag1" step="any" required>

        <h3>Segundo número</h3>
        Parte real: <input type="number" name="real2" step="any" required>
        Parte imaginaria: <input type="number" name="imag2" step="any" required>

        <br><br>
        <input type="submit" value="Calcular">
    </form>

<?php
if (isset($_POST["real1"])) {
    $c1 = new Complex($_POST["real1"], $_POST["imag1"]);
    $c2 = new Complex($_POST["real2"], $_POST["imag2"]);

    echo "<h3>Resultados</h3>";
    echo "Primer número: " . $c1->mostrar() . "<br>";
    echo "Segundo número: " . $c2->mostrar() . "<br>";
    echo "Suma: " . $c1->suma($c2)->mostrar() . "<br>";
    echo "Diferencia: " . $c1->resta($c2)->mostrar() . "<br>";
    echo "Producto: " . $c1->producto($c2)->mostrar() . "<br>";
}
?>
</body>
</html>
