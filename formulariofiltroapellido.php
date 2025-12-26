<?php
include("5recoge.php");
include 'config.php';

session_name("registro");
session_start();

// ¿Está autorizado a estar aquí?
if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}

include("cabecera.html");

$aviso = recoge("aviso");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
</head>
<body>

<h3>Buscar datos en la tabla MyCars por modelo</h3>

<?php
    if ($aviso != "") {
        print "<p style='color:red'>$aviso</p>";
    }
?>

<form method="POST" action="filtroapellido.php">

    <p>Introduce un modelo:
        <input type="text" name="modelo" required>
    </p>

    <p>
        <input type="submit" value="Consultar datos">
    </p>

</form>

</body>
</html>

<?php
include("pie.html");
?>