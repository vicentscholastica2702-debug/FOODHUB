<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "foodsDB";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset for security
$conn->set_charset("utf8mb4");

?>
