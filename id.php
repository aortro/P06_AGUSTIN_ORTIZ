<?php
include 'config.php';
include '5recoge.php';

session_name("registro");
session_start();

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}

$id_borrar = recoge("id_borrar");

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Aseguramos que el ID sea un entero para evitar inyecciones
$id_borrar = intval($id_borrar);

// Cambiamos la tabla a MyCars
$sql = "DELETE FROM MyCars WHERE id=$id_borrar";

if (!mysqli_query($conn, $sql)) {
    $error_mysql = urlencode(mysqli_error($conn));
    header("Location: idformulario.php?aviso=Error al borrar el registro: $error_mysql");
    exit();
} 
// Verificamos si realmente se borró algo
elseif (mysqli_affected_rows($conn) == 0) {
    header("Location: idformulario.php?aviso=El vehículo con ID $id_borrar no existe.");
    exit();
} 
else {
    header("Location: idformulario.php?aviso2=Vehículo eliminado correctamente.");
    exit();
}

// Cerramos la conexión
mysqli_close($conn);
?>