 <?php
include 'config.php';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// sql to create table
$sql = "CREATE TABLE MyCars (
  id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  marca VARCHAR(50) NOT NULL,
  modelo VARCHAR(50) NOT NULL,
  ano INT(4) NOT NULL,
  vin VARCHAR(17) NOT NULL UNIQUE,
  color VARCHAR(20),
  matricula VARCHAR(15) NOT NULL UNIQUE,
  reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)==false) {
  echo "Error creating table: " . mysqli_error($conn);
} else {
  echo "Table MyCars created successfully";
}

// Close connection
mysqli_close($conn);
?> 
