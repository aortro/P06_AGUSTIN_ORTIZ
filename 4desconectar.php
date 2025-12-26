<?php

include("5recoge.php");

session_name("registro");
session_start();

//Esta autorizado a estar aqui?

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}

include("cabecera.html");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>

<h3>¿Está seguro que desea cerrar la sesión?</h3>

<form method="POST" action="3procesa2.php">

    <p>
        <input type="submit" name="Si" value="Si">
        <input type="submit" name="No" value="No">
    </p>

</form>

</body>
</html>

<?php
include("pie.html");
?>