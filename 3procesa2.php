<?php

include("5recoge.php");

session_name("registro");
session_start();

//Esta autorizado a estar aqui?

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}


//Variables para los botones de la pagina desconectar

$si = recoge("Si"); 
$no = recoge("No");

//Acciones dependiendo a que le des

if ($si == "Si") {
    $_SESSION = array();
    session_destroy();
    header("Location: 1login.php?aviso1=Sesión cerrada correctamente.");
    exit();

} elseif ($no == "No") {
    header("Location: index.php");
    exit();

} else {
    header("Location: index.php");
    exit();
}
include("cabecera.html");

?>