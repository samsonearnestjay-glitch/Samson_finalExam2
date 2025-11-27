<?php
$host = "localhost"; 
$user = "u307194280_sampryncesshym";
$pass = "sAmson12@@";
$db   = "u307194280_apple";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    die("Database connection failed: " . $mysqli->connect_error);
}
?>
