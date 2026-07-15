

<?php
$servername = "localhost";
$username   = "root";       // tu usuario MySQL
$password   = "";           // tu contraseña MySQL
$database   = "posgrado_upea";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Datos del nuevo usuario
$usuario = "admin";
$clave   = "123456"; // contraseña real que quieres usar
$hash    = password_hash($clave, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, 'admin')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $hash);

if ($stmt->execute()) {
    echo "Usuario creado correctamente.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
