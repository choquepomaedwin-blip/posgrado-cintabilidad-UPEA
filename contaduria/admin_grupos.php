<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Crear nuevo grupo
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nuevo_grupo'])) {
    $nombre = $_POST['nombre'];
    $link   = $_POST['link'];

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

    $sql = "INSERT INTO grupos_whatsapp (nombre, link, imagen) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $link, $imagen);
    $stmt->execute();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Grupos de WhatsApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-grupo {
            max-width: 120px;
            height: auto;
            border-radius: 5px;
        }
        .admin-content {
            margin-left: 200px; /* ancho del menú */
            padding: 20px;      /* espacio interno */
        }
    </style>
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Menú lateral -->
    <?php include 'admin_header.php'; ?>

    <!-- Contenido principal -->
    <div class="flex-grow-1 admin-content">
        <h2 class="fw-bold mb-4">Gestión de Grupos de WhatsApp</h2>

        <!-- Formulario nuevo grupo -->
        <div class="card mb-4 shadow">
            <div class="card-header bg-success text-white">Añadir Grupo</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="nuevo_grupo" value="1">
                    <div class="mb-3"><label class="form-label">Nombre del Grupo</label><input type="text" name="nombre" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Link de WhatsApp</label><input type="text" name="link" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Imagen</label><input type="file" name="imagen" class="form-control" accept="image/*"></div>
                    <button type="submit" class="btn btn-success">Guardar Grupo</button>
                </form>
            </div>
        </div>

        <!-- Lista de grupos -->
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">Grupos Existentes</div>
            <div class="card-body">
                <table class="table table-striped table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nombre</th>
                            <th>Link</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM grupos_whatsapp ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td><a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank">Entrar</a></td>
                            <td>
                                <?php if (!empty($row['imagen'])): ?>
                                    <img src="<?php echo htmlspecialchars($row['imagen']); ?>" class="img-grupo">
                                <?php else: ?>
                                    <span class="text-muted">Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="editar_grupo.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar_grupo.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este grupo?');">
                                   Eliminar
                                </a>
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
