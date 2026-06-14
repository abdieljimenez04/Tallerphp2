<?php

class Mensaje
{
    public function formatMessage(string $mensaje): int
    {
        return printf("<i>%s</i>", $mensaje);
    }
}

class MensajeNegrita extends Mensaje
{
    public function formatMessage(string $mensaje): int
    {
        return printf("<b>%s</b>", $mensaje);
    }
}

$mensaje = new Mensaje();
$mensaje->formatMessage('Hola Mundo');      // imprime '<i>Hola Mundo</i>'
echo " ";
echo " ";
$mensaje = new MensajeNegrita();
$mensaje->formatMessage(' Hola Mundo');     // imprime '<b>Hola Mundo</b>'

?>