<?php

include("5recoge.php");
include 'config.php';

session_name("registro");
session_start();

//Esta autorizado a estar aqui?

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}

include("cabecera.html");

$aviso=recoge("aviso");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
</head>
<body>

<h3>Inserción de datos manuales en la tabla MyCars</h3>

<?php
    if (isset($aviso)) {
        print "<p style='color:red'>$aviso</p>";
    }
?>

<form method="POST" action="validaformulario.php">

    <p>Marca:
        <input type="text" name="marca" required>
    </p>
    
    <p>Modelo:
        <input type="text" name="modelo" required>
    </p>
    
    <p>Año: 
        <input type="number" name="ano" min="1886" max="2025" required>
    </p>
    
    <p>VIN (Bastidor):
        <input type="text" name="vin" minlength="17" maxlength="17" style="text-transform:uppercase" required>
    </p>
    
    <p>Color:
        <input type="text" name="color">
    </p>
    
    <p>Matrícula:
        <input type="text" name="matricula" pattern="[0-9]{4}[A-Z]{3}" required>
    </p>

    <p>
        <input type="submit" value="Agregar Vehículo">
        <button type="reset">Reset</button>
    </p>
</form>

<form action="index.php" method="GET">
<p><button type="submit">Volver</button></p>
</form>

</body>
</html>

<?php
include("pie.html");
?>