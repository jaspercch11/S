<?php
// db_connection.php

$servername = "localhost";
$username = "root";     // Default XAMPP username
$password = "";         // Default XAMPP password (empty)
$dbname = "sis_db";     // The database we just created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // This kills the script if the database is down
    die("Connection failed: " . $conn->connect_error);
}
?>