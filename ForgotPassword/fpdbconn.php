<?php
$hostname = "localhost";
$username = "root";
$password ="";
$dbname = "ceylon_insurance";
$conn = mysqli_connect($hostname,$username,$password,$dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully";

?>