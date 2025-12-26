<?php
include 'config.php';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

//Cambiamos la consulta para MyCars
$sql = "SELECT id, marca, modelo, ano, vin, color, matricula FROM MyCars";
$result = mysqli_query($conn, $sql);

if ($result == false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {
  // Fetch all results as an associative array
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  //Mostrar la estructura completa
  print "<pre>";
  print_r($rows);
  print "</pre>";

  //Cambiamos el bucle para mostrar los datos de los coches
  foreach ($rows as $row) {
    echo "ID: " . $row["id"] .
         " - Marca: " . $row["marca"] . 
         " - Modelo: " . $row["modelo"] .
         " - Año: " . $row["ano"] .
         " - VIN: " . $row["vin"] .
         " - Color: " . $row["color"] .
         " - Matrícula: " . $row["matricula"] . "<br>";
  }

} else {
  echo "0 results";
}

// Close connection
mysqli_close($conn);
?>