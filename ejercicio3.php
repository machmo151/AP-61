<?php
class Empleado {
    private $nombre;
    private $salarioHora;
    private $horasDia;

    public function __construct($nombre, $salarioHora, $horasDia) {
        $this->nombre = $nombre;
        $this->salarioHora = $salarioHora;
        $this->horasDia = $horasDia;
    }

    // Devuelve el salario mensual (salarioHora * horasDia * 30 días)
    public function getInfo($salarioHora, $horasDia) {
        return $salarioHora * $horasDia * 30;
    }

    // Añade 10€ al salarioHora si el salario mensual es inferior a 500€
    public function addSal() {
        if ($this->getInfo($this->salarioHora, $this->horasDia) < 500) {
            $this->salarioHora += 10;
        }
    }

    // Añade 5€ al salarioHora si trabaja más de 6 horas al día
    public function addWork() {
        if ($this->horasDia > 6) {
            $this->salarioHora += 5;
        }
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getSalarioHora() {
        return $this->salarioHora;
    }

    public function getHorasDia() {
        return $this->horasDia;
    }
}

$empleado = new Empleado("Ana", 5, 3);
echo "Salario mensual inicial: " . $empleado->getInfo($empleado->getSalarioHora(), $empleado->getHorasDia()) . "€<br>";

$empleado->addSal();
$empleado->addWork();

echo "Salario final de " . $empleado->getNombre() . ": " . $empleado->getInfo($empleado->getSalarioHora(), $empleado->getHorasDia()) . "€<br>";
