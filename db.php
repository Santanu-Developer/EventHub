<?php
$servername = "localhost";
$username = "root"; 
$password = "Vector@159823"; 
$dbname = "event"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
