<?php

include("5recoge.php");

session_name("registro");
session_start();

include("cabeceraindex.html");

//Creamos las variables de sesion si no existen

if (!isset($_SESSION["usuario"])) {
    $_SESSION["usuario"] = "";
}
if (!isset($_SESSION["contrasena"])) {
    $_SESSION["contrasena"] = "";
}
if (!isset($_SESSION["Identificar"])) {
    $_SESSION["Identificar"] = "";
}
if (!isset($_SESSION["Borrar"])) {
    $_SESSION["Borrar"] = "";
}

//Creamos las variables locales ligandolas a las variables de sesion

$usuario=$_SESSION["usuario"];
$contrasena=$_SESSION["contrasena"];
$identificar=$_SESSION["Identificar"];
$borrar=$_SESSION["Borrar"];

//Volcamos a las variables de sesion la informacion que hemos asignado a las variable locales

$_SESSION["usuario"]=$usuario;
$_SESSION["contrasena"]=$contrasena;
$_SESSION["Identificar"]=$identificar;
$_SESSION["Borrar"]=$borrar;

?>

<!------------------------------------------------------------------------------------------------------>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>

<!------------------------------------------------------------------------------------------------------>

<?php

//Posibles avisos

$aviso=recoge("aviso");
$aviso1=recoge("aviso1");

print "<p style=color:red>$aviso</p>";
print "<p style=color:green>$aviso1</p>";

?>

<!------------------------------------------------------------------------------------------------------>

<h3>Escriba su nombre usuario y contraseña</h1>

<form method="POST" action="2procesa.php">

<div class="form-group">
    <label><p>Usuario</label>
    <input type="text" name="usuario"></p>
    <label><p>Contraseña</label>
    <input type="text" name="contrasena"></p>
</div>
    
<p>
    <input type="submit" name="Identificar" value="Identificar">
    <input type="submit" name="Borrar" value="Borrar">    
</p>

</form>
        
</body>
</html>

<!-------------------------------------------------------------------------------------------------------->

<?php

include("pie.html");

?>