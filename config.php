<?php
$servername = "localhost"; // Change this if using a remote server
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "warehouse_inventory"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
