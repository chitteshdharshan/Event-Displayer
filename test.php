<?php
$conn = new mysqli("localhost", "root", "", "loginpage");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Database connected!";
?>
