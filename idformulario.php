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
$aviso2 = recoge("aviso2");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
</head>
<body>

<h3>Borrar un vehiculo por ID:</h3>

<?php 

if ($aviso != "") 
    print "<p style='color:red'>$aviso</p>"; 

if ($aviso2 != "") 
    print "<p style='color:green'>$aviso2</p>"; 
?>

<form method="POST" action="id.php">
    <p>ID:<input type="number" name="id_borrar" required></p>
    <p><input type="submit" value="Eliminar"></p>
</form>

<form action="index.php" method="GET">
    <p><button type="submit">Volver</button></p>
</form>

<?php 
include("pie.html"); 
?>