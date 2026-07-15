<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Crear nuevo programa
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nuevo_programa'])) {
    $nombre       = $_POST['nombre'];
    $tipo         = $_POST['tipo'];
    $precio       = $_POST['precio'];
    $descripcion  = $_POST['descripcion'];
    $duracion     = $_POST['duracion'];
    $carga_horaria= $_POST['carga_horaria'];
    $modalidad    = $_POST['modalidad'];
    $requisitos   = $_POST['requisitos'];
    $docente      = $_POST['docente'];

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

    $sql = "INSERT INTO programas 
            (nombre, tipo, precio, descripcion, duracion, carga_horaria, modalidad, requisitos, docente, imagen) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsssssss", $nombre, $tipo, $precio, $descripcion, $duracion, $carga_horaria, $modalidad, $requisitos, $docente, $imagen);
    $stmt->execute();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Programas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-programa {
            max-width: 120px;
            height: auto;
            border-radius: 0px;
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
        <h2 class="fw-bold mb-4">Gestión de Programas</h2>

        <!-- Formulario nuevo programa -->
        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">Añadir Programa</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="nuevo_programa" value="1">
                    <div class="mb-3"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="Diplomado">Diplomado</option>
                            <option value="Especialidad">Especialidad</option>
                            <option value="Maestría">Maestría</option>
                            <option value="Doctorado">Doctorado</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Precio (Bs)</label><input type="number" step="0.01" name="precio" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control" rows="3"></textarea></div>
                    <div class="mb-3"><label class="form-label">Duración</label><input type="text" name="duracion" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Carga Horaria</label><input type="text" name="carga_horaria" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Modalidad</label><input type="text" name="modalidad" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Requisitos (poner los requisitos una sobre otra, ejemplo)<br>
                    ci <br>
                    certificado <br>
                    matricula <br> </label><textarea name="requisitos" class="form-control" rows="3"></textarea></div>
                    <div class="mb-3"><label class="form-label">Nombre del Docente</label><input type="text" name="docente" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Imagen</label><input type="file" name="imagen" class="form-control" accept="image/*"></div>
                    <button type="submit" class="btn btn-success">Guardar Programa</button>
                </form>
            </div>
        </div>

        <!-- Lista de programas -->
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">Programas Existentes</div>
            <div class="card-body">
                <table class="table table-striped table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Precio</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM programas ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($row['tipo']); ?></td>
                            <td><?php echo number_format($row['precio'], 2); ?> Bs</td>
                            <td>
                                <?php if (!empty($row['imagen'])): ?>
                                    <img src="<?php echo htmlspecialchars($row['imagen']); ?>" class="img-programa">
                                <?php else: ?>
                                    <span class="text-muted">Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="editar_programa.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar_programa.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este programa?');">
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
