<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proceso</title>
</head>

<body>

<?php

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$correo = $_POST['correo'];

echo "<h1>Bienvenido: $nombre</h1>";
echo "<p>Edad: $edad años</p>";
echo "<p>Teléfono: $telefono</p>";
echo "<p>Dirección: $direccion</p>";
echo "<p>Correo: $correo</p>";

?>

</body>

</html>