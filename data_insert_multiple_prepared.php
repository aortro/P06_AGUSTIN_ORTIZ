<?php
include 'config.php';

// Create connection (procedural)
$conn = mysqli_connect($servername, $username, $password, $dbname);


// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";


//Preparamos la sentencia
$stmt = mysqli_prepare($conn,
    "INSERT INTO MyCars (marca, modelo, ano, vin, color, matricula)
     VALUES (?, ?, ?, ?, ?, ?)"
);

//Vinculamos los parámetros
mysqli_stmt_bind_param($stmt, "ssisss", $marca, $modelo, $ano, $vin, $color, $matricula);

// --------- PRIMER COCHE ---------
$marca     = "Tesla";
$modelo    = "Model 3";
$ano       = 2022;
$vin       = "5YJ3E1EB7NF123456";
$color     = "Pearl White";
$matricula = "1235TRH";
mysqli_stmt_execute($stmt);

// --------- SEGUNDO COCHE ---------
$marca     = "Toyota";
$modelo    = "Corolla";
$ano       = 2020;
$vin       = "JTDKN3EU2L1987654";
$color     = "Silver";
$matricula = "2372MHB";
mysqli_stmt_execute($stmt);

// --------- TERCER COCHE ---------
$marca     = "Ford";
$modelo    = "Mustang";
$ano       = 1967;
$vin       = "7F02C100001XXXXXX";
$color     = "Midnight Blue";
$matricula = "3453CFC";
mysqli_stmt_execute($stmt);

echo "New records created successfully";


// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>