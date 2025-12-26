<?php

include("5recoge.php");

session_name("registro");
session_start();

//Recolección de datos y botones del formulario

$usuario = recoge("usuario");
$contrasena = recoge("contrasena");
$identificar = recoge("Identificar"); 
$borrar = recoge("Borrar");
$desconectar = recoge("desconectar");

//Gestión del botón "Borrar"

if ($borrar == "Borrar") {
    $_SESSION["usuario"] = "";
    $_SESSION["contrasena"] = "";

    header("Location: 1login.php?aviso1=Campos borrados correctamente");
    exit();
}

//Gestión del botón "Identificar"

if ($identificar == "Identificar") {
    $_SESSION["usuario"] = $usuario;
    $_SESSION["contrasena"] = $contrasena;

    // Credenciales
    $USUARIO_VALIDO = "admin";
    $CONTRASENA_VALIDA = "P4ssw0rd";

    //Si son correctas
    if ($usuario === $USUARIO_VALIDO && $contrasena === $CONTRASENA_VALIDA) {
    $_SESSION["registro"] = true;
    header("Location: index.php?");
    exit();

    //Si no son correctas
    } else {
    header("Location: 1login.php?aviso=Las credenciales no son correctas");
    exit();
    }

}

    //Accesos no autorizados
    header("Location: 1login.php?aviso=Tienes que identificarte primero");
    exit();
    
    include("cabecera.html");

?>