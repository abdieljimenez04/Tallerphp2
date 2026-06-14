<?php

class Persona
{
    public string $nombre;

    public function getNombre(): string
    {
        return $this->nombre;
    }
}

$persona = new Persona();
$persona->nombre = 'Bob Smith';
echo $persona->getNombre(); // imprime 'Bob Smith'

?>