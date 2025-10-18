<?php
$host = "localhost";
$user = "root";      // user phpMyAdmin
$pass = "";          // password phpMyAdmin
$db   = "yota_ecourse";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
