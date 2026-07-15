<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE usuarios SET password=? WHERE usuario=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $hash, $usuario);
    if ($stmt->execute()) {
        $mensaje = "Contraseña actualizada correctamente.";
    } else {
        $mensaje = "Error al actualizar la contraseña.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Menú lateral -->
    <div class="bg-dark text-white p-3" style="width:200px; min-height:100vh;">
        <h5>Panel</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="admin.php" class="nav-link text-white">Programas</a></li>
            <li class="nav-item"><a href="admin_noticias.php" class="nav-link text-white">Noticias</a></li>
            <li class="nav-item"><a href="admin_tramites.php" class="nav-link text-white">Trámites</a></li>
            <li class="nav-item"><a href="admin_usuarios.php" class="nav-link text-white">Administradores</a></li>
            <li class="nav-item"><a href="cambiar_password.php" class="nav-link text-white">Cambiar Contraseña</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link text-danger">Cerrar Sesión</a></li>
        </ul>
    </div>

    <!-- Contenido principal -->
    <div class="flex-grow-1 p-4">
        <h2 class="fw-bold mb-4">Cambiar Contraseña de Administrador</h2>
        <?php if ($mensaje): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        <div class="card shadow">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Actualizar Contraseña</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
