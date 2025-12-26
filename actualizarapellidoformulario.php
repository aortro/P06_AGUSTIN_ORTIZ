<?php
include("5recoge.php");
include 'config.php';

session_name("registro");
session_start();

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse.");
    exit();
}

include("cabecera.html");

$aviso = recoge("aviso");
$aviso2 = recoge("aviso2");
?>

<h3>Actualizar matricula de vehiculo por ID:</h3>

<?php 
    if ($aviso != "") print "<p style='color:red'>$aviso</p>"; 
    if ($aviso2 != "") print "<p style='color:green'>$aviso2</p>"; 
?>

<form method="POST" action="actualizarapellido.php">
    <p>ID del vehículo: <input type="number" name="id_update" required></p>
    <p>Nueva matrícula: 
        <input type="text" 
               name="nueva_matricula" 
               pattern="[0-9]{4}[A-Za-z]{3}" 
               required>
    </p>
    
    <p><input type="submit" value="Actualizar Matrícula"></p>
</form>

<form action="index.php" method="GET">
    <p><button type="submit">Volver</button></p>
</form>

<?php include("pie.html"); ?>