<?php
$host = "localhost";
$username = "root";
$password = '';
$dbname = "punto_venta";
$port = 3309;  // O el puerto que uses

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>