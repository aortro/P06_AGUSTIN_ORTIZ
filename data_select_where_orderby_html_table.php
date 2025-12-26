<?php
include 'config.php';


// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);


// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";


//Lanzamos la consulta con todos los campos
$sql = "SELECT id, firstname, lastname, email, phone, user_code
  FROM MyGuests
  ORDER BY lastname";

$result = mysqli_query($conn, $sql);


if ($result==false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {


  // Convertir en array asociativo
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);


  echo "<table border=1>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>User Code</th>
        </tr>";


  foreach ($rows as $row) {
    echo "<tr>
            <td>".$row["id"]."</td>
            <td>".$row["firstname"]." ".$row["lastname"]."</td>
            <td>".$row["email"]."</td>
            <td>".$row["phone"]."</td>
            <td>".$row["user_code"]."</td>
          </tr>";
  }


  echo "</table>";


} else {
  echo "0 results";
}


// Close connection
mysqli_close($conn);
?>