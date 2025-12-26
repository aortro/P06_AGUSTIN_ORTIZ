<?php
include 'config.php';
include '5recoge.php';

session_name("registro");
session_start();

//Verificación de autorización
if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder.");
    exit();
}

//Lógica de base de datos
$modelo_buscado = recoge("modelo"); // Cambiado de 'apellido' a 'modelo'
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$modelo_buscado = mysqli_real_escape_string($conn, $modelo_buscado);

//Cambiamos la tabla a MyCars y los campos a los de vehículos
$sql = "SELECT id, marca, modelo, ano, vin, color, matricula
        FROM MyCars
        WHERE modelo LIKE '%$modelo_buscado%'"; // Usamos LIKE para búsquedas más flexibles

$result = mysqli_query($conn, $sql);

//Redirigir si no hay resultados
if ($result && mysqli_num_rows($result) === 0) {
    mysqli_close($conn);
    // Cambia el nombre del archivo de vuelta según cómo se llame tu formulario de búsqueda
    header("Location: buscar_modelo.php?aviso=El modelo '$modelo_buscado' no consta en nuestra base de datos.");
    exit();
}

//Si hay resultados, mostrar HTML
include("cabecera.html");

if ($result == false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
} else {
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo "<h3>Resultados encontrados para el modelo: $modelo_buscado</h3>";

    foreach ($rows as $row) {
        echo "<p style='border-bottom: 1px solid #ccc; padding: 10px;'>";
        echo "<strong>ID:</strong> " . $row["id"] .
             " | <strong>Coche:</strong> " . $row["marca"] . " " . $row["modelo"] .
             " | <strong>Año:</strong> " . $row["ano"] .
             " | <strong>Matrícula:</strong> " . $row["matricula"] .
             " | <strong>VIN:</strong> " . $row["vin"] .
             " | <strong>Color:</strong> " . $row["color"];
        echo "</p>";
    }
}
?>

<form action="index.php" method="GET">
    <p><button type="submit">Volver al Inicio</button></p>
</form>

<?php
mysqli_close($conn);
include("pie.html");
?>