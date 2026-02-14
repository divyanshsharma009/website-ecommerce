<?php
// Database configuration
$host = "localhost";
$user = "root";
$password = ""; 
$dbname = "sic_marketplace";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check if connection failed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>