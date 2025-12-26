<?php
include 'config.php';
include '5recoge.php';

session_name("registro");
session_start();

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse.");
    exit();
}

// Recogemos los dos datos del formulario
$id_update = recoge("id_update");
$nueva_matricula = recoge("nueva_matricula");

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Limpiamos los datos

$id_update = intval($id_update);
$nueva_matricula = strtoupper(mysqli_real_escape_string($conn, $nueva_matricula));

// Sentencia SQL para actualizar la tabla MyCars

$sql = "UPDATE MyCars SET matricula='$nueva_matricula' WHERE id=$id_update";

if (!mysqli_query($conn, $sql)) {
    $error_mysql = urlencode(mysqli_error($conn));
    
    // Redirigimos al formulario de actualización de matrícula
    header("Location: actualizarapellidoformulario.php?aviso=Error al actualizar: $error_mysql");
    exit();
} 

elseif (mysqli_affected_rows($conn) == 0) {
    header("Location: actualizarapellidoformulario.php?aviso=No se realizó ningún cambio (ID no existe o matrícula idéntica).");
    exit();
} 

else {
    header("Location: actualizarapellidoformulario.php?aviso2=Matrícula actualizada correctamente a $nueva_matricula.");
    exit();
}

mysqli_close($conn);
?>