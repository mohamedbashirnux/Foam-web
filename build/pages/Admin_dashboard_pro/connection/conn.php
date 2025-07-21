<?php
// Database connection for admin management
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "foam";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?> 