<?php
$host = "localhost";   // usually localhost
$user = "root";        // your MySQL username (default is root in XAMPP/WAMP)
$pass = "";            // your MySQL password (leave empty if none in XAMPP)
$dbname = "gikomba.db";  // your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
