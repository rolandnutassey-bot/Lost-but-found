<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "lost_found";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    error_log("db.php: Database connection failed: " . $conn->connect_error);
    die("Connection failed. Please try again later.");
}

?>
