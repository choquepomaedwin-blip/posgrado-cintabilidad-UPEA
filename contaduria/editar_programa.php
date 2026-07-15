<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? 0;

// Obtener datos actuales
$sql = "SELECT * FROM programas WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$programa = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre       = $_POST['nombre'];
    $tipo         = $_POST['tipo'];
    $precio       = $_POST['precio'];
    $descripcion  = $_POST['descripcion'];
    $imagen       = $_POST['imagen'];
    $duracion     = $_POST['duracion'];
    $carga_horaria= $_POST['carga_horaria'];
    $modalidad    = $_POST['modalidad'];
    $requisitos   = $_POST['requisitos'];
    $docente      = $_POST['docente'];

    $sql = "UPDATE programas 
            SET nombre=?, tipo=?, precio=?, descripcion=?, imagen=?, duracion=?, carga_horaria=?, modalidad=?, requisitos=?, docente=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsssssssi", $nombre, $tipo, $precio, $descripcion, $imagen, $duracion, $carga_horaria, $modalidad, $requisitos, $docente, $id);
    $stmt->execute();

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Programa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Editar Programa</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($programa['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control" value="<?php echo htmlspecialchars($programa['tipo']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="text" name="precio" class="form-control" value="<?php echo htmlspecialchars($programa['precio']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"><?php echo htmlspecialchars($programa['descripcion']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <input type="text" name="imagen" class="form-control" value="<?php echo htmlspecialchars($programa['imagen']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Duración</label>
            <input type="text" name="duracion" class="form-control" value="<?php echo htmlspecialchars($programa['duracion']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Carga Horaria</label>
            <input type="text" name="carga_horaria" class="form-control" value="<?php echo htmlspecialchars($programa['carga_horaria']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Modalidad</label>
            <input type="text" name="modalidad" class="form-control" value="<?php echo htmlspecialchars($programa['modalidad']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Requisitos</label>
            <textarea name="requisitos" class="form-control"><?php echo htmlspecialchars($programa['requisitos']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Docente</label>
            <input type="text" name="docente" class="form-control" value="<?php echo htmlspecialchars($programa['docente']); ?>">
        </div>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <a href="admin.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
