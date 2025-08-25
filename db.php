<?php
$servername = "localhost";   // usually localhost
$username = "root";           // your MySQL username
$password = "";               // your MySQL password (empty if none)
$database = "college_website"; // your database name
$port = 3307;                 // MySQL port (from your config, e.g., 3307)


$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
// Connection successful
// echo "Connected successfully";
?>
