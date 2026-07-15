<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: admin_noticias.php");
    exit();
}

// Obtener noticia
$sql = "SELECT * FROM noticias WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$noticia = $result->fetch_assoc();
$stmt->close();

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $fecha = $_POST['fecha'];
    $contenido = $_POST['contenido'];

    // Manejo de imagen
    $imagen = $noticia['imagen'];
    if (!empty($_FILES['imagen']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imagen = $targetDir . basename($_FILES["imagen"]["name"]);
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $imagen);
    }

    $sql = "UPDATE noticias SET titulo=?, fecha=?, contenido=?, imagen=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $titulo, $fecha, $contenido, $imagen, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_noticias.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Noticia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-preview {
            max-width: 200px;
            height: auto;
            border-radius: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Menú lateral -->
    <div class="bg-dark text-white p-3" style="width:200px; min-height:100vh;">
        <h5>Panel</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="admin.php" class="nav-link text-white">Programas</a></li>
            <li class="nav-item"><a href="admin_noticias.php" class="nav-link text-white">Noticias</a></li>
            <li class="nav-item"><a href="admin_contactos.php" class="nav-link text-white">Contactos</a></li>
            <li class="nav-item"><a href="admin_tramites.php" class="nav-link text-white">Trámites</a></li>
            <li class="nav-item"><a href="admin_usuarios.php" class="nav-link text-white">Administradores</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link text-danger">Cerrar Sesión</a></li>
        </ul>
    </div>

    <!-- Contenido principal -->
    <div class="flex-grow-1 p-4">
        <h2 class="fw-bold mb-4">Editar Noticia</h2>

        <div class="card shadow">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" class="form-control" 
                               value="<?php echo htmlspecialchars($noticia['titulo']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" 
                               value="<?php echo htmlspecialchars($noticia['fecha']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contenido</label>
                        <textarea name="contenido" class="form-control" rows="5" required><?php 
                            echo htmlspecialchars($noticia['contenido']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Imagen actual</label><br>
                        <?php if (!empty($noticia['imagen'])): ?>
                            <img src="<?php echo htmlspecialchars($noticia['imagen']); ?>" class="img-preview">
                        <?php else: ?>
                            <span class="text-muted">Sin imagen</span>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cambiar imagen</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                    <a href="admin_noticias.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
