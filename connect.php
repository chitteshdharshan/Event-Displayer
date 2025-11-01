<?php
// connect.php
$servername = "localhost";
$username   = "root";   // change if different
$password   = "";       // change if different
$dbname     = "Event";  // <-- updated to your database name (from screenshot)

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
