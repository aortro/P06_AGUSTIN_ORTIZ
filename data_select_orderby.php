<?php
include 'config.php';

//Crear conexión
$conn = mysqli_connect($servername, $username, $password, $dbname);

//Comprobar conexión
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

//Cambiamos la tabla a MyCars y los campos
$sql = "SELECT id, marca, modelo, ano, vin, color, matricula 
        FROM MyCars 
        ORDER BY marca";

$result = mysqli_query($conn, $sql);

if ($result == false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {

  //Convertir todo a un array asociativo
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  //Recorrer con foreach usando los nuevos nombres de columna
  foreach ($rows as $row) {
    echo "ID: " . $row["id"] .
         " - Coche: " . $row["marca"] . " " . $row["modelo"] .
         " - Año: " . $row["ano"] .
         " - VIN: " . $row["vin"] .
         " - Color: " . $row["color"] .
         " - Matrícula: " . $row["matricula"] . "<br>";
  }

} else {
  echo "0 resultados";
}

//Cerrar conexión
mysqli_close($conn);
?>