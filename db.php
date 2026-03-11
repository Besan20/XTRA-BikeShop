<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "velocity_cycles";

$conn = mysqli_connect($hostname, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database");

mysqli_select_db($conn, $database);
?>