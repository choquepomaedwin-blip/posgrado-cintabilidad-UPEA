<?php
$servername = "localhost";
$username   = "root";       // tu usuario MySQL
$password   = "";           // tu contraseña MySQL
$database   = "posgrado_upea";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
