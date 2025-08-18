<?php
// Database connection parameters
$host = "localhost";
$username = "root";
$password = "123Mohamed123";
$database = "chemical_hub";

// Create database connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");
?> 