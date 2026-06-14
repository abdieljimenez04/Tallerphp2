<?php

class Persona
{
    protected string $nombre;
    protected int $edad;

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    private function callToPrivateNombreYEdad(): string
    {
        return "{$this->nombre} tiene {$this->edad} años de edad.";
    }

    protected function callToProtectedNombreYEdad(): string
    {
        return "{$this->nombre} tiene {$this->edad} años de edad.";
    }
}

class Empleado extends Persona
{
    private string $designacion;
    private string $salario;

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function setEdad(int $edad): void
    {
        $this->edad = $edad;
    }

    public function getDesignacion(): string
    {
        return $this->designacion;
    }

    public function setDesignacion(string $designacion): void
    {
        $this->designacion = $designacion;
    }

    public function getSalario(): string
    {
        return $this->salario;
    }

    public function setSalario(string $salario): void
    {
        $this->salario = $salario;
    }

    public function getNombreYEdad(): string
    {
        return $this->callToProtectedNombreYEdad();
    }
}

$empleado = new Empleado();
$empleado->setNombre('Bob Smith');
$empleado->setEdad(30);
$empleado->setDesignacion('Ingeniero de Software');
$empleado->setSalario('30K');

echo $empleado->getNombre();                    // imprime 'Bob Smith'
echo " ";
echo " tiene ", $empleado->getEdad(), " años."; // imprime '30 años'
echo " ";
echo " Es ", $empleado->getDesignacion();       // imprime 'Ingeniero de Software'
echo " ";
echo " tiene un salario de ", $empleado->getSalario(); // imprime '30K'
echo " ";
echo " y ", $empleado->getNombreYEdad();        // imprime 'Bob Smith tiene 30 años de edad.'
echo " ";
// echo $empleado->callToPrivateNombreYEdad();  // produce 'Error Fatal'

?>