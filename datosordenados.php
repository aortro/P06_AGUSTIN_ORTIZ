<?php
include 'config.php';
include '5recoge.php';

session_name("registro");
session_start();

// ¿Está autorizado a estar aquí?
if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}

include("cabecera.html");

// Recogemos el valor del botón (ASC o DESC)
$orden = recoge("orden");

// Validación de seguridad para la variable $orden
if ($orden !== "ASC" && $orden !== "DESC") {
    $orden = "ASC"; 
}

// Conexión
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Lanzamos la consulta usando la tabla MyCars y ordenando por marca
$sql = "SELECT id, marca, modelo, ano, vin, color, matricula
        FROM MyCars
        ORDER BY marca $orden";

$result = mysqli_query($conn, $sql);

// Mostrar resultados
echo "<h3>Lista de vehículos ordenada $orden por marca</h3>";

if ($result == false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    //Mostramos los campos de los coches
    foreach ($rows as $row) {
        echo "<p style='border-bottom: 1px solid #eee; padding: 5px;'>";
        echo "<strong>ID:</strong> " . $row["id"] .
             " - <strong>Coche:</strong> " . $row["marca"] . " " . $row["modelo"] .
             " - <strong>Año:</strong> " . $row["ano"] .
             " - <strong>Matrícula:</strong> " . $row["matricula"] .
             " - <strong>Color:</strong> " . $row["color"];
        echo "</p>";
    }

    ?>
    <form action="datosordenadosformulario.php" method="GET">
        <p><button type="submit">Volver</button></p>
    </form>
    <?php

} 
else {
    // Si no hay datos, cerramos conexión antes de redirigir
    mysqli_close($conn);
    header("Location: datosordenadosformulario.php?aviso=Todavía no existen vehículos en la base de datos.");
    exit();
}

mysqli_close($conn);
include("pie.html");
?>