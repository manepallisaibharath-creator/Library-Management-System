<?php
$servername = "localhost";
$username = "root";  // Change to your MySQL user
$password = "";      // Change to your MySQL password
$dbname = "library_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>