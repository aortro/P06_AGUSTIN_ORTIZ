<?php
include 'config.php';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

//Lanzamos la consulta
$sql = "SELECT id, firstname, lastname, email, phone, user_code FROM MyGuests WHERE lastname = 'DOE'";
$result = mysqli_query($conn, $sql);

if ($result==false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {
  // Fetch all results as an associative array
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  // Debug: mostrar la estructura completa
  print "<pre>";
  print_r($rows);
  print "</pre>";

  // Mostrar todos los campos
  foreach ($rows as $row) {
    echo "id: " . $row["id"] .
         " - Name: " . $row["firstname"] . " " . $row["lastname"] .
         " - Email: " . $row["email"] .
         " - Phone: " . $row["phone"] .
         " - Code: " . $row["user_code"] . "<br>";
  }

} else {
  echo "0 results";
}

// Close connection
mysqli_close($conn);
?>