<?php
$host = "localhost";
$user = "pikrul";
$pass = "123";
$database = "ujian";

$link = mysqli_connect($host, $user, $pass, $database);

// Check connection
if ($link === false) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Connected successfully";
?>

