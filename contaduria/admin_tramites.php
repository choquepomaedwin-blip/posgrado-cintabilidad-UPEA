<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$result = $conn->query("SELECT * FROM formularios ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Formularios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Barra lateral -->
  <?php include 'admin_header.php'; ?>
<div class="flex-grow-1 p-4" style="margin-left:100px;">
    <!-- Aquí va el contenido específico del módulo -->
</div>



    <!-- Contenido principal -->
    <div class="container mt-5">
        <h2 class="fw-bold mb-4">Formularios de Inscripción</h2>
        <a href="nuevo_tramite.php" class="btn btn-success mb-3">+ Nuevo Formulario</a>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Título</th>
                    <th>Programa</th>
                    <th>Requisitos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php while($f = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($f['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($f['tipo_programa']); ?></td>
                    <td><?php echo htmlspecialchars($f['requisitos']); ?></td>
                    <td>
                        <a href="editar_tramite.php?id=<?php echo $f['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar_tramite.php?id=<?php echo $f['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
