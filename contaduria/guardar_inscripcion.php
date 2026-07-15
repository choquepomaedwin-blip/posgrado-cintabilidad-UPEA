<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO inscripciones 
            (programa_tipo, programa_nombre, ap_paterno, ap_materno, nombres, ci, exp, correo, celular) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss",
        $_POST['programa_tipo'],
        $_POST['programa_nombre'],
        $_POST['ap_paterno'],
        $_POST['ap_materno'],
        $_POST['nombres'],
        $_POST['ci'],
        $_POST['exp'],
        $_POST['correo'],
        $_POST['celular']
    );
    $stmt->execute();
    $stmt->close();

    header("Location: tramites.php"); // página de confirmación
    exit();
}
?>
