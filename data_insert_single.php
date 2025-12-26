 <?php
include 'config.php';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

//Insert data in the table MyGuests
$sql = "INSERT INTO MyCars (marca, modelo, ano, vin, color, matricula)
VALUES ('Mercedes-Benz', 'G-Class', '2007', 'WBANE53557C111791', 'Indigo', '6546PQR')";

if (!mysqli_query($conn, $sql)) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
else {
    echo "New record created successfully";
}

// Close connection
mysqli_close($conn);
?>

