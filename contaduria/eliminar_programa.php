<?php
session_start();
include 'config.php';

// Verificar sesión
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Validar ID recibido
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Preparar y ejecutar eliminación
    $sql = "DELETE FROM programas WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Redirigir al panel
header("Location: admin.php");
exit();
?>
