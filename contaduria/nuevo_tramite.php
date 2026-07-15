<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $requisitos = $_POST['requisitos'];
    $tipo_programa = $_POST['tipo_programa'];
    $campos = $_POST['campos']; // JSON con los campos

    $sql = "INSERT INTO formularios (titulo, requisitos, tipo_programa, campos) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $titulo, $requisitos, $tipo_programa, $campos);
    $stmt->execute();

    header("Location: admin_tramites.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Formulario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Crear Nuevo Formulario</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Requisitos</label>
            <textarea name="requisitos" class="form-control" rows="4"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo de Programa</label>
            <select name="tipo_programa" class="form-select">
                <option value="Diplomado">Diplomado</option>
                <option value="Especialidad">Especialidad</option>
                <option value="Maestría">Maestría</option>
                <option value="Doctorado">Doctorado</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Campos del Formulario (JSON)</label>
            <textarea name="campos" class="form-control" rows="5" 
            placeholder='[{"label":"Nombre","type":"text"},{"label":"CI","type":"text"},{"label":"Foto","type":"file"}]'></textarea>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="admin_tramites.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
