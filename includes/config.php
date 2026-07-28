<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "activity";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Failed to connect to database: " . mysqli_connect_error());
}
?>