<?php
$servername = "localhost";
$username = "Tidaporn7";
$password = "1234567";
$db = "tidaporn7";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $db);
// Check connection
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully";
?>