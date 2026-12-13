<?php
class Matrix {
    private $filas;
    private $columnas;
    private $elementos;

    // Inicializa la matriz 2D con ceros
    public function __construct($filas, $columnas) {
        $this->filas = $filas;
        $this->columnas = $columnas;
        $this->elementos = array();
        for ($i = 0; $i < $filas; $i++) {
            for ($j = 0; $j < $columnas; $j++) {
                $this->elementos[$i][$j] = 0;
            }
        }
    }

    public function getFilas() {
        return $this->filas;
    }

    public function getColumnas() {
        return $this->columnas;
    }

    public function setElemento($i, $j, $valor) {
        $this->elementos[$i][$j] = $valor;
    }

    public function getElemento($i, $j) {
        return $this->elementos[$i][$j];
    }

    // Llena toda la matriz con valores aleatorios del 1 al 9
    public function llenar() {
        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $this->columnas; $j++) {
                $this->elementos[$i][$j] = rand(1, 9);
            }
        }
    }

    // Muestra la matriz en una tabla HTML
    public function mostrar() {
        echo "<table border='1'>";
        for ($i = 0; $i < $this->filas; $i++) {
            echo "<tr>";
            for ($j = 0; $j < $this->columnas; $j++) {
                echo "<td>" . $this->elementos[$i][$j] . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }

    // Suma: solo si tienen las mismas filas y columnas. Si no, devuelve null
    public function sumar($otra) {
        if ($this->filas != $otra->getFilas() || $this->columnas != $otra->getColumnas()) {
            return null;
        }
        $resultado = new Matrix($this->filas, $this->columnas);
        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $this->columnas; $j++) {
                $resultado->setElemento($i, $j, $this->elementos[$i][$j] + $otra->getElemento($i, $j));
            }
        }
        return $resultado;
    }

    // Multiplicación: solo si las columnas de la primera = filas de la segunda. Si no, devuelve null
    public function multiplicar($otra) {
        if ($this->columnas != $otra->getFilas()) {
            return null;
        }
        $resultado = new Matrix($this->filas, $otra->getColumnas());
        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $otra->getColumnas(); $j++) {
                $suma = 0;
                for ($k = 0; $k < $this->columnas; $k++) {
                    $suma += $this->elementos[$i][$k] * $otra->getElemento($k, $j);
                }
                $resultado->setElemento($i, $j, $suma);
            }
        }
        return $resultado;
    }
}

// Dos matrices con valores aleatorios
$m1 = new Matrix(2, 3);
$m2 = new Matrix(2, 3);
$m1->llenar();
$m2->llenar();

echo "<h3>Matriz 1</h3>";
$m1->mostrar();
echo "<h3>Matriz 2</h3>";
$m2->mostrar();

echo "<h3>Suma</h3>";
$suma = $m1->sumar($m2);
if ($suma == null) {
    echo "Arrays cannot be added";
} else {
    $suma->mostrar();
}

echo "<h3>Multiplicación</h3>";
$producto = $m1->multiplicar($m2);
if ($producto == null) {
    echo "Arrays cannot be multiplied";
} else {
    $producto->mostrar();
}
