<?php
include("5recoge.php");
include 'config.php';

session_name("registro");
session_start();

// ¿Está autorizado a estar aquí?
if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder.");
    exit();
}

//Recogida de datos del formulario
$marca     = recoge("marca");
$modelo    = recoge("modelo");
$ano       = recoge("ano");
$vin       = recoge("vin");
$color     = recoge("color");
$matricula = recoge("matricula");

//Validaciones

// Verificar que no estén vacíos
if ($marca == "" || $modelo == "" || $ano == "" || $vin == "" || $matricula == "") {
    header("Location: formulario.php?aviso=Error: Todos los campos obligatorios deben estar rellenos.");
    exit();
}

// Validación de Año
if (!filter_var($ano, FILTER_VALIDATE_INT) || $ano < 1886 || $ano > 2026) {
    header("Location: formulario.php?aviso=Error: El año no es válido.");
    exit();
}

// Validación de VIN
if (!preg_match("/^[A-Z0-9]{17}$/i", $vin)) {
    header("Location: formulario.php?aviso=Error: El VIN debe tener 17 caracteres alfanuméricos.");
    exit();
}

// Validación de Matrícula
if (!preg_match("/^[0-9]{4}[a-zA-Z]{3}$/", $matricula)) {
    header("Location: formulario.php?aviso=Error: La matrícula debe tener 4 números y 3 letras.");
    exit();
}

//Inserción en Base de Datos

// Crear conexión
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Comprobar conexión
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Preparar la consulta para la tabla MyCars
$marca     = mysqli_real_escape_string($conn, $marca);
$modelo    = mysqli_real_escape_string($conn, $modelo);
$vin       = strtoupper(mysqli_real_escape_string($conn, $vin));
$matricula = strtoupper(mysqli_real_escape_string($conn, $matricula));

$sql = "INSERT INTO MyCars (marca, modelo, ano, vin, color, matricula)
        VALUES ('$marca', '$modelo', '$ano', '$vin', '$color', '$matricula')";

if (!mysqli_query($conn, $sql)) {
    // Si hay error (por ejemplo, VIN o Matrícula duplicada)
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
} else {
    echo "New record created successfully";
}

// Cerrar conexión
mysqli_close($conn);
?>