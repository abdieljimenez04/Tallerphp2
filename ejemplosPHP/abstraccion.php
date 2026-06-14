<?php

class Empleado
{
    public string $nombre;
    public string $apellido;
    public int $edad;

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getApellido(): string
    {
        return $this->apellido;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }
}

$empleado = new Empleado();
$empleado->nombre = 'Bob';
echo $empleado->getNombre(), " ";           // imprime 'Bob '
$empleado->apellido = 'Smith';
echo " ", $empleado->getApellido(), " ";    // imprime 'Smith'
$empleado->edad = 20;                       // Corregido: int, no string
echo " tiene ", $empleado->getEdad(), " años";  // imprime '20'

?>
