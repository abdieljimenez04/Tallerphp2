<?php

class Persona
{
    private string $nombre;

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }
}

$persona = new Persona();
// $persona->nombre = 'Bob Smith'; // Así lanza un error
$persona->setNombre('Bob Smith');
echo $persona->getNombre(); // imprime 'Bob Smith'

?>