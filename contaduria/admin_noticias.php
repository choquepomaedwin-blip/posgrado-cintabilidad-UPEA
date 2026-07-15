<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Crear nueva noticia
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nueva_noticia'])) {
    $titulo = $_POST['titulo'];
    $fecha = $_POST['fecha'];
    $contenido = $_POST['contenido'];

    // Manejo de imagen
    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imagen = $targetDir . basename($_FILES["imagen"]["name"]);
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $imagen);
    }

    $sql = "INSERT INTO noticias (titulo, fecha, contenido, imagen) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $titulo, $fecha, $contenido, $imagen);
    $stmt->execute();
    $stmt->close();
}

// Eliminar noticia
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM noticias WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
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
    <title>Panel Administrativo - Noticias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .contenido-corto {
            max-width: 400px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }
        .img-noticia {
            max-width: 120px;
            height: auto;
            border-radius: 5px;
        }
    </style>
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Menú lateral -->
<?php include 'admin_header.php'; ?>
<div class="flex-grow-1 p-4" style="margin-left:100px;">
    <!-- Aquí va el contenido específico del módulo -->
</div>


    <!-- Contenido principal -->
    <div class="flex-grow-1 p-4">
        <h2 class="fw-bold mb-4">Gestión de Noticias</h2>

        <!-- Formulario nueva noticia -->
        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">Añadir Noticia</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="nueva_noticia" value="1">
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contenido</label>
                        <textarea name="contenido" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Imagen</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-success">Guardar Noticia</button>
                </form>
            </div>
        </div>

        <!-- Lista de noticias -->
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">Noticias Existentes</div>
            <div class="card-body">
                <table class="table table-striped table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Título</th>
                            <th>Fecha</th>
                            <th>Contenido</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM noticias ORDER BY fecha DESC");
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                            <td class="contenido-corto"><?php echo nl2br(htmlspecialchars($row['contenido'])); ?></td>
                            <td>
                                <?php if (!empty($row['imagen'])): ?>
                                    <img src="<?php echo htmlspecialchars($row['imagen']); ?>" class="img-noticia">
                                <?php else: ?>
                                    <span class="text-muted">Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="editar_noticia.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="admin_noticias.php?eliminar=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
